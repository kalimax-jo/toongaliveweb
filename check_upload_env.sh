# PHP limits
php -i | grep -E 'upload_max_filesize|post_max_size|max_file_uploads|memory_limit'

# Web server body limit (nginx; ignore if using Apache)
nginx -T 2>/dev/null | grep -i client_max_body_size

# Disk space overall and /tmp
df -h

df -h /tmp

# /tmp permissions
ls -ld /tmp

