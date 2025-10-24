<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReelAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Reel::with(['vendor', 'product'])->orderByDesc('created_at');

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $perPage = $request->input('per_page', 15);
        $reels = $query->paginate($perPage);
        return response()->json($reels);
    }

    public function approve($id)
    {
        $reel = Reel::findOrFail($id);
        $reel->status = 'approved';
        $reel->save();
        return response()->json(['status' => 'approved', 'reel' => $reel]);
    }

    public function reject(Request $request, $id)
    {
        $reel = Reel::findOrFail($id);
        $reel->status = 'rejected';
        if ($request->filled('reason')) {
            $reel->moderation_reason = $request->input('reason');
        }
        $reel->save();
        return response()->json(['status' => 'rejected', 'reel' => $reel]);
    }

    public function feature($id)
    {
        $reel = Reel::findOrFail($id);
        $reel->is_featured = true;
        $reel->save();
        return response()->json(['featured' => true, 'reel' => $reel]);
    }

    public function unfeature($id)
    {
        $reel = Reel::findOrFail($id);
        $reel->is_featured = false;
        $reel->save();
        return response()->json(['featured' => false, 'reel' => $reel]);
    }

    public function destroy($id)
    {
        $reel = Reel::findOrFail($id);
        $reel->delete();
        return response()->json(['deleted' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'video_url' => 'nullable|string|max:1000',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:51200',
            'duration' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'product_id' => 'nullable|integer|exists:products,id'
        ]);

        // map product_id to linked_product_id (model uses linked_product_id)
        if (isset($data['product_id'])) {
            $data['linked_product_id'] = $data['product_id'];
            unset($data['product_id']);
        }

        // vendor_id is optional for admin-created reels; use provided or authenticated user if available
        $vendorId = $request->input('vendor_id') ?? auth()->id();
        if ($vendorId) {
            $data['vendor_id'] = $vendorId;
        } else {
            // explicit null to ensure DB nullable column is set
            $data['vendor_id'] = null;
        }

        // handle file upload if provided
        if ($request->hasFile('video_file')) {
            $upload = $this->handleUploadedFile($request->file('video_file'));
            if ($upload) {
                $data['video_type'] = 'local';
                $data['video_url'] = $upload['path'];
            }
        }

        // detect type + thumbnail if URL provided
        if (!empty($data['video_url'])) {
            $preview = $this->detectVideoType($data['video_url']);
            if ($preview['type']) $data['video_type'] = $preview['type'];
            if (!empty($preview['thumbnail'])) $data['thumbnail'] = $preview['thumbnail'];
        }

        $reel = Reel::create($data);

        return response()->json(['message' => 'Reel created', 'reel' => $reel], 201);
    }

    public function update(Request $request, $id)
    {
        $reel = Reel::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'video_url' => 'nullable|string|max:1000',
            'video_file' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:51200',
            'duration' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'product_id' => 'nullable|integer|exists:products,id'
        ]);

        if (isset($data['product_id'])) {
            $data['linked_product_id'] = $data['product_id'];
            unset($data['product_id']);
        }

        // handle file upload if provided
        if ($request->hasFile('video_file')) {
            $upload = $this->handleUploadedFile($request->file('video_file'));
            if ($upload) {
                $data['video_type'] = 'local';
                $data['video_url'] = $upload['path'];
            }
        }

        // detect type + thumbnail if URL provided and changed
        if (!empty($data['video_url']) && $data['video_url'] !== $reel->video_url) {
            $preview = $this->detectVideoType($data['video_url']);
            if ($preview['type']) $data['video_type'] = $preview['type'];
            if (!empty($preview['thumbnail'])) $data['thumbnail'] = $preview['thumbnail'];
        }

        $reel->fill($data);
        $reel->save();

        return response()->json(['message' => 'Reel updated', 'reel' => $reel]);
    }

    // preview detection endpoint (does not create a reel)
    public function preview(Request $request)
    {
        $request->validate(['video_url' => 'nullable|string|max:1000', 'video_file' => 'nullable|file']);

        // if file provided, return local preview path (not saved permanently yet)
        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $tmpPath = $file->store('temp_reels');
            return response()->json(['type' => 'local', 'preview' => Storage::url($tmpPath), 'tmp_path' => $tmpPath]);
        }

        $url = $request->input('video_url');
        if (!$url) {
            return response()->json(['type' => null]);
        }

        $preview = $this->detectVideoType($url);
        return response()->json($preview);
    }

    protected function handleUploadedFile($file)
    {
        $path = $file->store('reels');
        return ['path' => Storage::url($path), 'raw_path' => $path];
    }

    protected function detectVideoType($url)
    {
        $result = ['type' => null, 'thumbnail' => null, 'embed' => null];

        // YouTube (extract id and create privacy-enhanced embed)
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtube\.com\/embed\/|youtu\.be\/)([A-Za-z0-9_-]+)/', $url, $m)) {
            $id = $m[1];
            $result['type'] = 'youtube';
            // use nocookie domain for better privacy and embed compatibility
            $result['embed'] = "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1";
            $result['thumbnail'] = "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
            return $result;
        }

        // TikTok (attempt to extract video id for embed)
        if (preg_match('#tiktok\.com/(@[A-Za-z0-9._-]+/video/([0-9]+))#', $url, $m) || preg_match('#tiktok\.com\/video\/([0-9]+)#', $url, $m)) {
            // prefer numeric id at index 2 or 1
            $id = $m[2] ?? $m[1] ?? null;
            if ($id) {
                $result['type'] = 'tiktok';
                $result['embed'] = "https://www.tiktok.com/embed/v2/{$id}";
                return $result;
            }
            // fallback to general tiktok URL embed
            $result['type'] = 'tiktok';
            $result['embed'] = $url;
            return $result;
        }

        // Google Drive: convert to preview URL when possible
        if (Str::contains($url, 'drive.google.com')) {
            // extract file id from patterns like /d/FILEID/ or open?id=FILEID
            if (preg_match('#/d/([a-zA-Z0-9_-]+)#', $url, $m) || preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $url, $m)) {
                $fid = $m[1];
                $result['type'] = 'gdrive';
                $result['embed'] = "https://drive.google.com/file/d/{$fid}/preview";
                return $result;
            }
            $result['type'] = 'gdrive';
            $result['embed'] = $url;
            return $result;
        }

        // fallback: http(s) direct link
        if (preg_match('/^https?:\/\//', $url)) {
            $result['type'] = 'link';
            $result['embed'] = $url;
        }

        return $result;
    }

    public function toggleStatus($id)
    {
        $reel = Reel::findOrFail($id);
        $reel->is_active = !$reel->is_active;
        $reel->save();
        return response()->json(['message' => 'Status toggled', 'is_active' => $reel->is_active]);
    }
}
