<?php

namespace Modules\Home\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;
use Modules\Services\Models\ServiceModel;

class Home extends BaseController
{
    public function index(): string
    {
        $serviceModel = new ServiceModel();

        $data['title']       = "{$this->brand} | Storage & Packers Movers {$this->city}";
        $data['description'] = "{$this->brand} offers CCTV-monitored storage units, safe packing and moving services in {$this->city}. Flexible plans, 24/7 support. Call " . $this->comp['phone'] . ".";
        $data['page']        = 'home';
        $data['module']      = 'home';
        $data['view_file']   = 'Modules\Home\Views\home';
        $data['services']    = $serviceModel->getAll();

        return Template::layout1($data);
    }
}
