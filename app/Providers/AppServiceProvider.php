<?php

namespace App\Providers;

use App\Filesystem\SupabaseS3Client;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter as LeagueS3Adapter;
use League\Flysystem\AwsS3V3\PortableVisibilityConverter;
use League\Flysystem\Filesystem;
use League\Flysystem\Visibility;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('s3', function ($app, array $config): AwsS3V3Adapter {
            $s3Config = [
                'version' => 'latest',
                'region' => $config['region'],
                'credentials' => array_filter([
                    'key' => $config['key'],
                    'secret' => $config['secret'],
                    'token' => $config['token'] ?? null,
                ]),
                'use_path_style_endpoint' => (bool) ($config['use_path_style_endpoint'] ?? true),
                'request_checksum_calculation' => 'when_required',
                'response_checksum_validation' => 'when_required',
                'http' => $config['http'] ?? [],
            ];

            if (! empty($config['endpoint'])) {
                $s3Config['endpoint'] = $config['endpoint'];
            }

            if (isset($config['http_handler'])) {
                $s3Config['http_handler'] = $config['http_handler'];
            }

            $client = new SupabaseS3Client($s3Config);
            $adapter = new LeagueS3Adapter(
                $client,
                $config['bucket'],
                (string) ($config['root'] ?? ''),
                new PortableVisibilityConverter($config['visibility'] ?? Visibility::PRIVATE),
                null,
                [],
                $config['stream_reads'] ?? true,
            );

            $flysystem = new Filesystem($adapter, [
                'visibility' => $config['visibility'] ?? Visibility::PRIVATE,
                'retain_visibility' => false,
            ]);

            return new AwsS3V3Adapter($flysystem, $adapter, $config, $client);
        });
    }
}
