<?php
	function compress_image($source_url, $destination_url, $quality)
    {
		try{
			$info = getimagesize($source_url);
			if ($info['mime'] == 'image/jpeg') $image = imagecreatefromjpeg($source_url);
			elseif ($info['mime'] == 'image/gif') $image = imagecreatefromgif($source_url);
			elseif ($info['mime'] == 'image/png') $image = imagecreatefrompng($source_url);
			return imagejpeg($image, $destination_url, $quality);
		} catch(Exception $ex) {
			return false;
		}
    }
?>