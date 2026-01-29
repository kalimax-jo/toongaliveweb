<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeliveryBonusSettingsController extends Controller
{
    public function show()
    {
        $settings = Setting::getByCategory('delivery_bonus')->toArray();
        $defaults = $this->defaults();

        return response()->json(array_merge($defaults, $settings));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_pay_base_amount' => 'required|numeric|min:0',
            'delivery_bonus_base_amount' => 'required|numeric|min:0',
            'delivery_bonus_max_minutes' => 'required|integer|min:0',
            'delivery_bonus_deduct_interval_minutes' => 'required|integer|min:1',
            'delivery_bonus_deduct_amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $this->setSetting(
            'delivery_pay_base_amount',
            $request->input('delivery_pay_base_amount'),
            'float',
            'Default base pay per delivery.'
        );
        $this->setSetting(
            'delivery_bonus_base_amount',
            $request->input('delivery_bonus_base_amount'),
            'float',
            'Default bonus amount per delivery.'
        );
        $this->setSetting(
            'delivery_bonus_max_minutes',
            $request->input('delivery_bonus_max_minutes'),
            'integer',
            'Minutes before deductions begin.'
        );
        $this->setSetting(
            'delivery_bonus_deduct_interval_minutes',
            $request->input('delivery_bonus_deduct_interval_minutes'),
            'integer',
            'Minutes between bonus deductions.'
        );
        $this->setSetting(
            'delivery_bonus_deduct_amount',
            $request->input('delivery_bonus_deduct_amount'),
            'float',
            'Amount deducted each interval.'
        );

        return response()->json([
            'message' => 'Delivery bonus settings updated.',
            'settings' => Setting::getByCategory('delivery_bonus')->toArray(),
        ]);
    }

    protected function defaults(): array
    {
        return [
            'delivery_pay_base_amount' => 0,
            'delivery_bonus_base_amount' => 0,
            'delivery_bonus_max_minutes' => 0,
            'delivery_bonus_deduct_interval_minutes' => 10,
            'delivery_bonus_deduct_amount' => 0,
        ];
    }

    protected function setSetting(string $key, $value, string $type, string $description): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $value,
                'type' => $type,
                'category' => 'delivery_bonus',
                'label' => ucwords(str_replace('_', ' ', $key)),
                'description' => $description,
                'is_public' => false,
            ]
        );
        Setting::clearCache();
    }
}
