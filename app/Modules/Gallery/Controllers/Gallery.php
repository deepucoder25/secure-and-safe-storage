<?php

namespace Modules\Gallery\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Gallery extends BaseController
{
    public function photo_gallery(): string
    {
        $db = \Config\Database::connect();
        $photos = $db->table('gallery')
            ->where('status', 1)
            ->orderBy('auto_id', 'DESC')
            ->get()
            ->getResult();

        $data['title']       = "Photo Gallery | Our Storage Facility | {$this->brand}";
        $data['description'] = "See photos of our secure storage facility, packing work, moving trucks and relocation team at {$this->brand}, {$this->city}.";
        $data['page']        = 'photo-gallery';
        $data['module']      = 'gallery';
        $data['photos']      = $photos;
        $data['view_file']   = 'Modules\Gallery\Views\photo_gallery';

        return Template::layout2($data);
    }

    public function video_gallery(): string
    {
        $db = \Config\Database::connect();
        $videos = $db->table('video_gallery')
            ->where('status', 1)
            ->orderBy('auto_id', 'DESC')
            ->get()
            ->getResult();

        $data['title']       = "Video Gallery | {$this->brand}";
        $data['description'] = "Watch videos of our storage facility, safe packing process and moving operations to see how {$this->brand} handles your belongings with care.";
        $data['page']        = 'video-gallery';
        $data['module']      = 'gallery';
        $data['videos']      = $videos;
        $data['view_file']   = 'Modules\Gallery\Views\video_gallery';

        return Template::layout2($data);
    }
}
