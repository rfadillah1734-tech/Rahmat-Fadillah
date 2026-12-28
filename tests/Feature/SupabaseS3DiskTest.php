<?php

namespace Tests\Feature;

use App\Filesystem\SupabaseS3Client;
use App\Models\TeachingMaterial;
use Aws\S3\Exception\S3Exception;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\FulfilledPromise;
use GuzzleHttp\Promise\RejectedPromise;
use GuzzleHttp\Psr7\Response;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Tests\TestCase;

class SupabaseS3DiskTest extends TestCase
{
    protected function tearDown(): void
    {
        Storage::forgetDisk('s3');

        parent::tearDown();
    }

    #[Test]
    public function default_material_disk_remains_local_and_can_be_switched_to_s3(): void
    {
        $this->assertSame('local', TeachingMaterial::fileDisk());

        config()->set('filesystems.materials_disk', 's3');
        $this->assertSame('s3', TeachingMaterial::fileDisk());

        config()->set('filesystems.materials_disk', 'local');
        $this->assertSame('local', TeachingMaterial::fileDisk());
    }

    #[Test]
    public function supabase_s3_disk_uploads_without_acl_md5_or_checksum_headers(): void
    {
        $recorded = [];

        $httpHandler = function (RequestInterface $request) use (&$recorded): FulfilledPromise {
            $recorded[] = [
                'method' => $request->getMethod(),
                'uri' => (string) $request->getUri(),
                'headers' => $request->getHeaders(),
                'body' => (string) $request->getBody(),
            ];

            $response = match ($request->getMethod()) {
                'HEAD' => new Response(200, [
                    'Content-Length' => '11',
                    'Content-Type' => 'application/pdf',
                    'ETag' => '"abc123"',
                ]),
                'GET' => new Response(200, [
                    'Content-Length' => '11',
                    'Content-Type' => 'application/pdf',
                    'ETag' => '"abc123"',
                ], 'PDF-CONTENT'),
                'DELETE' => new Response(204),
                default => new Response(200, ['ETag' => '"abc123"'], '<PutObjectResult><ETag>"abc123"</ETag></PutObjectResult>'),
            };

            return new FulfilledPromise($response);
        };

        config()->set('filesystems.disks.s3', [
            'driver' => 's3',
            'key' => 'supabase-s3-access-key',
            'secret' => 'supabase-s3-secret-key',
            'region' => 'ap-northeast-1',
            'bucket' => 'teaching-materials',
            'endpoint' => 'https://ujaayzfpmidkzxglozum.supabase.co/storage/v1/s3',
            'use_path_style_endpoint' => true,
            'visibility' => 'private',
            'stream_reads' => true,
            'throw' => true,
            'http_handler' => $httpHandler,
        ]);
        Storage::forgetDisk('s3');

        $disk = Storage::disk('s3');
        $this->assertInstanceOf(AwsS3V3Adapter::class, $disk);

        $stored = $disk->put('materials/modul.pdf', 'PDF-CONTENT');
        $this->assertNotFalse($stored);

        $file = UploadedFile::fake()->createWithContent('rps.pdf', '%PDF-1.4 test');
        config()->set('filesystems.materials_disk', 's3');
        $storedPath = $file->store('teaching-materials', TeachingMaterial::fileDisk());
        $this->assertIsString($storedPath);
        $this->assertStringStartsWith('teaching-materials/', $storedPath);
        $this->assertStringEndsWith('.pdf', $storedPath);

        $this->assertTrue($disk->exists('materials/modul.pdf'));
        $this->assertSame(11, $disk->size('materials/modul.pdf'));

        $response = $disk->download('materials/modul.pdf', 'modul.pdf');
        $this->assertInstanceOf(StreamedResponse::class, $response);

        ob_start();
        $response->sendContent();
        $streamedContent = ob_get_clean();
        $this->assertSame('PDF-CONTENT', $streamedContent);

        $disk->delete('materials/modul.pdf');

        $putRequests = array_values(array_filter(
            $recorded,
            fn (array $request): bool => $request['method'] === 'PUT'
        ));
        $this->assertCount(2, $putRequests);
        $this->assertSame(
            'https://ujaayzfpmidkzxglozum.supabase.co/storage/v1/s3/teaching-materials/materials/modul.pdf',
            $putRequests[0]['uri']
        );

        foreach ($recorded as $request) {
            foreach ($request['headers'] as $headerName => $values) {
                $lower = strtolower($headerName);
                $this->assertNotSame('x-amz-acl', $lower, 'ACL header harus tidak dikirim ke Supabase S3.');
                $this->assertNotSame('content-md5', $lower, 'Content-MD5 tidak didukung Supabase S3.');
                $this->assertFalse(str_starts_with($lower, 'x-amz-checksum-'), 'Header checksum tidak boleh dikirim ke Supabase S3.');
                $this->assertNotSame('x-amz-sdk-checksum-algorithm', $lower);
            }

            $this->assertStringStartsWith('https://ujaayzfpmidkzxglozum.supabase.co/storage/v1/s3/teaching-materials/', $request['uri']);
        }

        $methods = array_column($recorded, 'method');
        $this->assertContains('GET', $methods);
        $this->assertContains('DELETE', $methods);
        $this->assertSame(0, $this->countMethods($methods, 'POST'));
    }

    #[Test]
    public function s3_client_throws_s3_exception_on_supabase_error_responses(): void
    {
        config()->set('filesystems.disks.s3', [
            'driver' => 's3',
            'key' => 'supabase-s3-access-key',
            'secret' => 'supabase-s3-secret-key',
            'region' => 'ap-northeast-1',
            'bucket' => 'teaching-materials',
            'endpoint' => 'https://ujaayzfpmidkzxglozum.supabase.co/storage/v1/s3',
            'use_path_style_endpoint' => true,
            'visibility' => 'private',
            'stream_reads' => true,
            'throw' => true,
            'http_handler' => function (RequestInterface $request): RejectedPromise {
                $response = new Response(
                    403,
                    ['Content-Type' => 'application/xml'],
                    '<Error><Code>AccessDenied</Code><Message>Access Denied</Message></Error>'
                );

                return new RejectedPromise([
                    'exception' => RequestException::create($request, $response),
                    'connection_error' => false,
                    'response' => $response,
                ]);
            },
        ]);
        Storage::forgetDisk('s3');

        $disk = Storage::disk('s3');
        $this->assertInstanceOf(SupabaseS3Client::class, $disk->getClient());

        foreach ([fn () => $disk->put('materials/ditolak.pdf', 'isi'), fn () => $disk->exists('materials/ditolak.pdf')] as $operation) {
            $s3ExceptionFound = false;

            try {
                $operation();
            } catch (\Throwable $exception) {
                for ($current = $exception; $current !== null; $current = $current->getPrevious()) {
                    if ($current instanceof S3Exception) {
                        $s3ExceptionFound = true;
                        $this->assertSame('AccessDenied', (string) $current->getAwsErrorCode());
                    }
                }
            }

            $this->assertTrue($s3ExceptionFound, 'Operasi S3 harus melempar S3Exception asli, bukan class not found.');
        }
    }

    private function countMethods(array $methods, string $needle): int
    {
        return count(array_filter($methods, fn (string $method): bool => $method === $needle));
    }
}
