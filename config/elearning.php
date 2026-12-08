<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Video storage
    |--------------------------------------------------------------------------
    |
    | Lesson videos live on a private disk and are only served through the
    | authorized streaming route. Swap the disk to "s3" (or similar) without
    | touching application code.
    |
    */
    'video_disk' => env('ELEARNING_VIDEO_DISK', 'local'),

    'video_directory' => 'lessons/videos',

    /*
    |--------------------------------------------------------------------------
    | Upload limit
    |--------------------------------------------------------------------------
    |
    | Maximum lesson video size in kilobytes. Defaults to 200 MB.
    |
    */
    'max_video_size_kb' => (int) env('ELEARNING_MAX_VIDEO_SIZE_KB', 204800),
];
