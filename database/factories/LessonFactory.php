<?php

namespace Database\Factories;

use App\Enums\LessonStatus;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'position' => 0,
            'video_status' => LessonStatus::Pending,
        ];
    }

    /**
     * Attach a real, playable sample clip and let the model derive metadata.
     */
    public function withVideo(): static
    {
        return $this->afterCreating(function (Lesson $lesson): void {
            $path = 'lessons/videos/test-'.$lesson->id.'.mp4';

            Storage::disk(Lesson::videoDisk())->put(
                $path,
                file_get_contents(database_path('seeders/samples/web.mp4')),
            );

            $lesson->update([
                'video_path' => $path,
                'video_original_name' => 'contoh-lesson.mp4',
            ]);
        });
    }
}
