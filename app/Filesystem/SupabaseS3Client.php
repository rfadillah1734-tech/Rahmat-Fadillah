<?php

namespace App\Filesystem;

use Aws\S3\Exception\S3Exception;
use Aws\S3\ObjectUploader;
use Aws\S3\S3Client;

class SupabaseS3Client extends S3Client
{
    public function __construct(array $args)
    {
        $args['service'] = 's3';
        $args['exception_class'] = S3Exception::class;

        parent::__construct($args);
    }

    public function upload($bucket, $key, $body, $acl = 'private', array $options = [])
    {
        return $this->uploadAsync($bucket, $key, $body, $acl, $options)->wait();
    }

    public function uploadAsync($bucket, $key, $body, $acl = 'private', array $options = [])
    {
        return (new ObjectUploader($this, $bucket, $key, $body, null, $options))->promise();
    }
}
