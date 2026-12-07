<?php

namespace Tests\Feature\Services;

use App\Services\FileStorageService;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileStorageServiceTest extends TestCase
{
    private FileStorageService $storage;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->storage = app(FileStorageService::class);
    }

    public function test_upload_stores_the_file_in_the_given_directory(): void
    {
        $path = $this->storage->upload(UploadedFile::fake()->image('avatar.jpg'), 'avatars');

        $this->publicDisk()->assertExists($path);
        $this->assertStringStartsWith('avatars/', $path);
        $this->assertStringEndsWith('.jpg', $path);
    }

    public function test_delete_removes_the_file(): void
    {
        $path = $this->storage->upload(UploadedFile::fake()->image('avatar.jpg'), 'avatars');

        $this->assertTrue($this->storage->delete($path));
        $this->publicDisk()->assertMissing($path);
    }

    public function test_delete_returns_false_when_the_path_is_empty(): void
    {
        $this->assertFalse($this->storage->delete(null));
        $this->assertFalse($this->storage->delete(''));
    }

    public function test_replace_stores_the_new_file_and_deletes_the_previous_one(): void
    {
        $previousPath = $this->storage->upload(UploadedFile::fake()->image('old.jpg'), 'avatars');

        $newPath = $this->storage->replace(
            UploadedFile::fake()->image('new.jpg'),
            $previousPath,
            'avatars',
        );

        $this->publicDisk()->assertMissing($previousPath);
        $this->publicDisk()->assertExists($newPath);
    }

    public function test_replace_without_a_previous_path_only_stores_the_new_file(): void
    {
        $path = $this->storage->replace(
            UploadedFile::fake()->image('new.jpg'),
            null,
            'avatars',
        );

        $this->publicDisk()->assertExists($path);
    }

    public function test_url_returns_null_when_the_path_is_empty(): void
    {
        $this->assertNull($this->storage->url(null));
        $this->assertNull($this->storage->url(''));
    }

    public function test_url_returns_the_public_url_of_the_file(): void
    {
        $path = $this->storage->upload(UploadedFile::fake()->image('avatar.jpg'), 'avatars');

        $url = $this->storage->url($path);

        $this->assertNotNull($url);
        $this->assertStringContainsString($path, $url);
    }

    private function publicDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk;
    }
}
