<?php
<?php
return [
    'PAGINATION_LIMIT' => 10,
    'UPLOAD_TYPES' => ['image/jpeg', 'image/png', 'image/gif'],
    'UPLOAD_MAX_SIZE' => 5 * 1024 * 1024, // 5MB
    'ALLOWED_EXTENSIONS' => ['jpg', 'jpeg', 'png', 'gif'],
    'PASSWORD_MIN_LENGTH' => 6,
    'USERNAME_MIN_LENGTH' => 3,
    'USERNAME_MAX_LENGTH' => 20,
    'SESSION_LIFETIME' => 7200, // 2 hours
    'CACHE_TTL' => 3600, // 1 hour
];