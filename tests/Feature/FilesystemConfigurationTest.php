<?php

namespace Tests\Feature;

use Tests\TestCase;

class FilesystemConfigurationTest extends TestCase
{
    public function test_public_disk_uses_cloud_object_storage_when_it_is_the_default_disk(): void
    {
        $configuration = $this->loadFilesystemConfiguration([
            'FILESYSTEM_DISK' => 'public',
            'AWS_ACCESS_KEY_ID' => 'cloud-access-key',
            'AWS_SECRET_ACCESS_KEY' => 'cloud-secret-key',
            'AWS_REGION' => 'auto',
            'AWS_BUCKET' => 'choir-media',
            'AWS_URL' => 'https://media.example.test',
            'AWS_ENDPOINT_URL' => 'https://storage.example.test',
        ]);

        $this->assertSame('s3', $configuration['disks']['public']['driver']);
        $this->assertSame('choir-media', $configuration['disks']['public']['bucket']);
        $this->assertSame('https://media.example.test', $configuration['disks']['public']['url']);
        $this->assertArrayNotHasKey('visibility', $configuration['disks']['public']);
    }

    public function test_public_disk_uses_local_storage_when_local_is_the_default_disk(): void
    {
        $configuration = $this->loadFilesystemConfiguration([
            'FILESYSTEM_DISK' => 'local',
            'AWS_BUCKET' => 'unused-bucket',
        ]);

        $this->assertSame('local', $configuration['disks']['public']['driver']);
        $this->assertSame(storage_path('app/public'), $configuration['disks']['public']['root']);
        $this->assertSame('public', $configuration['disks']['public']['visibility']);
    }

    /**
     * @param  array<string, string>  $environment
     * @return array<string, mixed>
     */
    private function loadFilesystemConfiguration(array $environment): array
    {
        $originalEnvironment = [];

        foreach ($environment as $key => $value) {
            $originalEnvironment[$key] = [
                'process' => getenv($key),
                'env' => $_ENV[$key] ?? null,
                'server' => $_SERVER[$key] ?? null,
                'had_env' => array_key_exists($key, $_ENV),
                'had_server' => array_key_exists($key, $_SERVER),
            ];

            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        try {
            return require base_path('config/filesystems.php');
        } finally {
            foreach ($originalEnvironment as $key => $original) {
                if ($original['process'] === false) {
                    putenv($key);
                } else {
                    putenv("{$key}={$original['process']}");
                }

                if ($original['had_env']) {
                    $_ENV[$key] = $original['env'];
                } else {
                    unset($_ENV[$key]);
                }

                if ($original['had_server']) {
                    $_SERVER[$key] = $original['server'];
                } else {
                    unset($_SERVER[$key]);
                }
            }
        }
    }
}
