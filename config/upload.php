<?php 
 return array (
  'default' => 
  array (
    'ext' => 'bmp|png|jpeg|jpg|gif|mp3|wma|wav|amr|mp4|apk',
    'size' => '1',
    'method' => 1,
    'enable_thumb' => 1,
  ),
  'oss' => 
  array (
    'enable_oss' => 2,
    'key' => env('OSS_ACCESS_KEY_ID'),
    'secret' => env('OSS_ACCESS_KEY_SECRET'),
    'bucket' => 'vk666',
    'region' => 'oss-cn-beijing',
    'url' => 'http://vk666.oss-cn-beijing.aliyuncs.com',
  ),
);