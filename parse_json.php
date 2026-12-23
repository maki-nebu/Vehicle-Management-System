<?php
$content = file_get_contents('api_output.json');
$content = mb_convert_encoding($content, 'UTF-8', 'UTF-16LE');
$jsonStr = trim(preg_replace('/^.*?\{/s', '{', $content));
$data = json_decode($jsonStr, true);
if (!$data) { 
    echo 'failed to decode JSON' . PHP_EOL; 
    print_r(json_last_error_msg());
} else { 
    echo count($data['pending_jobs']) . ' pending jobs' . PHP_EOL; 
    print_r($data['pending_jobs']); 
}
