<?php

namespace App\Controller\Component;

require_once ('ArGD.php');

use Cake\Controller\Component;
use ArabicGD;


class ImagesComponent extends Component
{

    public $allowed_ext = [
        'images' => ['jpg', 'jpeg', 'gif', 'png'],
        'media' => ['swf', 'flv'],
        'doc' => ['doc', 'pdf', 'docx']
    ];
    public $max_upload_size = 3500;// per kilobyte
    public $Error_Msg = [];
    public $photosname = [];

    function url_uploader2($path, $file, $name, $thumb)
    {
        // Download the raw image to a temp file first
        $origExt = $this->getExt($file);
        $tmpName = $name . '.' . $origExt;
        $tmpPath = $path . '/' . $tmpName;

        @$rawImage = file_get_contents($file);

        if (!$rawImage) {
            return false;
        }

        if (!file_put_contents($tmpPath, $rawImage)) {
            return false;
        }

        // Convert to WebP
        $webpName = $name . '.webp';
        $webpPath = $path . '/' . $webpName;
        $converted = $this->url_createWebp($tmpPath, $webpPath);

        // Remove the temp original-format file
        @unlink($tmpPath);

        if (!$converted) {
            return false;
        }

        // Generate thumbnails for the WebP file
        for ($i = 0; $i < count($thumb); $i++) {
            if ($thumb[$i]['doThumb']) {
                $this->resizer($webpPath, $path . '/' . $thumb[$i]['dst'] . '/' . $webpName, $thumb[$i]['w'], $thumb[$i]['h'], 0);
            }
        }

        return $webpName;
    }

    public function url_uploader($path, $file, $name, $thumb, $isFtp = false)
    {
        
        try{
            if (is_string($file)) {
                $uploaded = $this->url_createWebp($file, $path . '/' . $name);
            } elseif (isset($file['tmp_name'])) {
                $base64_img = substr($file['tmp_name'], strpos($file['tmp_name'], 'base64,')+7 );
                $gdObject = $this->base64_to_gd( $base64_img );
                if($gdObject){
                    $uploaded = $this->gd_createWebp($gdObject, $path . '/' . $name);
                    imagedestroy($gdObject); // Free memory
                }
            } else {
                $destination = $path . '/' . $name;
                if (move_uploaded_file($file, $destination)) {
                    $uploaded = $name;
                } else {
                    return false;
                }
            }
            if ($uploaded) {
                for ($i = 0; $i < count($thumb); $i++) {
                    if ($thumb[$i]['doThumb']) {
                        $this->resizer($path . '/' . $uploaded , $path . '/' . $thumb[$i]['dst'] . '/' . $uploaded , $thumb[$i]['w'], $thumb[$i]['h'], 0);
                        if( $isFtp ){
                            $this->ftp_uploader($isFtp, "$path/$uploaded", "/public_html/pms2/webroot/$path/$uploaded");
                            $this->ftp_uploader($isFtp, "$path/$uploaded", "/public_html/pms2/webroot/$path/{$thumb[$i]['dst']}/$uploaded");
                            // 'img/test/thumb/img.webp', '/public_html/pms2/webroot/img/test/thumb/img.webp';
                        }
                    }
                }
                $this->photosname[] = $uploaded;
                if( $isFtp ){
                    $this->ftp_uploader($isFtp, $path . '/' . $uploaded, $path . $uploaded);
                    dd($path . '/' . $uploaded);
                }
                return $uploaded;
            } else {
                return false;
            }
        }catch(\Exception $e){
            echo $e->getMessage();
            return false;
        }
    }

    public function resizer($sourcePath, $destinationPath, $newWidth, $newHeight, $crop = 0, $watermark = false) 
    {
        // Get image information
        $imageInfo = @getimagesize($sourcePath);
        
        if ($imageInfo === false) {
            return false;
        }
    
        list($originalWidth, $originalHeight) = $imageInfo;

        $newHeight = floor( ($newWidth / ($originalWidth+1)) * $originalHeight );

        $mime = $imageInfo['mime'];
    
        // Create source image based on mime type
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $sourceImage = @imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $sourceImage = @imagecreatefrompng($sourcePath);
                break;
            // case 'image/gif':
            //     $sourceImage = @imagecreatefromgif($sourcePath);
            //     break;
            case 'image/webp':
                $sourceImage = @imagecreatefromwebp($sourcePath);
                break;
            default:
                return false;
        }
    
        if(!$sourceImage){
            return $this->do_copy($sourcePath, $destinationPath);
        }
        
        // Create a blank canvas for the resized image
        if(!$resizedImage = imagecreatetruecolor($newWidth, $newHeight)){
            return $this->do_copy($sourcePath, $destinationPath);
        }

        // Preserve transparency for PNG and WebP
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
            $transparent = imagecolorallocatealpha($resizedImage, 0, 0, 0, 127);
            imagefill($resizedImage, 0, 0, $transparent);
        }
    
        // Resize the image
        if( !imagecopyresampled(
            $resizedImage,
            $sourceImage,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $originalWidth, $originalHeight
        ) ){
            return $this->do_copy($sourcePath, $destinationPath);
        };
    
        // Save the resized image to the destination path
        $extension = strtolower(pathinfo($destinationPath, PATHINFO_EXTENSION));
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                @imagejpeg($resizedImage, $destinationPath, 90); // Quality 90 for JPEG
                break;
            case 'png':
                @imagepng($resizedImage, $destinationPath, 9); // Compression level 8 for PNG
                break;
            // case 'gif':
            //     @imagegif($resizedImage, $destinationPath);
            //     break;
            case 'webp':
                @imagewebp($resizedImage, $destinationPath, 99); // Quality 80 for WebP
                break;
            default:
            return false;
        }
    
        // Free memory
        imagedestroy($sourceImage);
        imagedestroy($resizedImage);
    
        return true;
    }

    public function deleteFile($path, $img)
    {
        if (is_array($img)) {
            foreach ($img as $file) {
                if (is_array($file)) {
                    continue;
                }
                @unlink($path . '/' . $file);
                @unlink($path . '/thumb/' . $file);
                @unlink($path . '/middle/' . $file);
            }
            return true;
        }
        @unlink($path . '/' . $img);
        @unlink($path . '/thumb/' . $img);
        @unlink($path . '/middle/' . $img);
        return true;
    }
    
    private function do_copy($inputPath, $outputPath) 
    {
        if (copy($inputPath, $outputPath)) {
            copy($inputPath, preg_replace('/([^\/]+)$/', 'thumb/$1', $outputPath) );
            return basename($outputPath);
        } else {
            return false;
        }
    }

    private function ftp_uploader($ftp_conn, $localFile, $remoteFile)
    {
        if (ftp_put($ftp_conn, $remoteFile, $localFile, FTP_BINARY)) {
            return true;
        } 
        return false;
    }

    private function url_createWebp($inputPath, $outputPath, $quality = 99) 
    {

        // Get image information
        $imageInfo = @getimagesize($inputPath);

        if (!$imageInfo) {
            return $this->do_copy($inputPath, $outputPath);
        }
    
        $mime = $imageInfo['mime'];
    
        // Create an image resource based on its mime type
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $image = @imagecreatefromjpeg($inputPath);
                break;
            case 'image/png':
                $image = @imagecreatefrompng($inputPath);
                // Handle transparency for PNG
                if(is_object( $image )){
                    @imagepalettetotruecolor($image);
                    @imagealphablending($image, true);
                    @imagesavealpha($image, true);
                }else{
                    return $this->do_copy($inputPath, $outputPath);
                }
                break;
            case 'image/webp':
                $image = @imagecreatefromwebp($outputPath);
                break;
            default:
                // For unsupported formats, copy the file as is and return the copied file's path
                return $this->do_copy($inputPath, $outputPath);
        }
        
        if(!$image){
            return $this->do_copy($inputPath, $outputPath);
        }
        // Generate a WebP filename
        $convertedName = str_replace(
            '.' . pathinfo($outputPath, PATHINFO_EXTENSION),
            '.webp',
            $outputPath
        );
    
        // Save the image as WebP
        if (!@imagewebp($image, $convertedName, $quality)) {
            return $this->do_copy($inputPath, $outputPath);
        }
    
        // Free up memory
        imagedestroy($image);
    
        // Return the new WebP file path
        return basename($convertedName);
    }

    private function gd_createWebp($gdObject, $destination, $quality = 99)
    {
        // Generate a WebP filename
        $convertedName = str_replace(
            '.' . pathinfo($destination, PATHINFO_EXTENSION),
            '.webp',
            $destination
        );
        if (imagewebp($gdObject, $convertedName, $quality)) {
            return basename($convertedName);
        } else {
            return false;
        }
    }
    
    private function base64_to_gd($base64)
    {
        $imageData = base64_decode($base64);
        if ($imageData === false) {
            return false;
        }
        return imagecreatefromstring($imageData);
    }

    private function getPhotosNames()
    {
        $imgs = implode(",", $this->photosname);
        $this->photosname = [];
        return $imgs;
    }

    private function getExt($file)
    {
        if(is_array($file)){
            $fileext = explode('/', $file['type'] ?? $file)[1];
        }else{
            $file_arr = explode(".", $file);
            $fileext = $file_arr[count($file_arr)-1];
        }
        switch ($fileext) {
            case 'jpeg':
            case 'jpg':
                $res = 'jpg';
                break;

            default:
                $res = $fileext;
                break;
        }
        return $res;
    }

}
?>