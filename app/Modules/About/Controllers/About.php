<?php

namespace Modules\About\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class About extends BaseController
{
    public function index(): string
    {
        $data['title']       = "About {$this->brand} | Storage Experts in {$this->city}";
        $data['description'] = "Since " . $this->comp['startYear'] . ", {$this->brand} has provided secure storage units, packing and moving in {$this->city}. Meet our trained team and see why families trust us.";
        $data['page']        = 'about';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\about';

        return Template::layout2($data);
    }

    public function choose(): string
    {
        $data['title']       = "Why Choose Us | Safe Storage & Moving in {$this->city}";
        $data['description'] = "CCTV-monitored units, pest control, fire safety, trained crew and transparent pricing. Discover why customers choose {$this->brand} in {$this->city}.";
        $data['page']        = 'why-choose-us';
        $data['module']      = 'whychooseus';
        $data['view_file']   = 'Modules\WhyChooseUs\Views\why_choose_us';

        return Template::layout2($data);
    }

    public function faqs(): string
    {
        $data['title']       = "Storage, Packers & Movers FAQs in {$this->city} | {$this->brand}";
        $data['description'] = "FAQs on storage units, packers and movers charges, packing, vehicle shifting and transit insurance in {$this->city}. Get clear answers from {$this->brand}.";
        $data['page']        = 'faqs';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\faqs';

        return Template::layout2($data);
    }

    public function testimonials(): string
    {
        $reviewsMdl = new \Modules\Reviews\Models\Reviews_mdl();

        $data['title']       = "Customer Testimonials | {$this->brand} – Packers & Movers {$this->city}";
        $data['description'] = "Read testimonials from customers who stored and moved their belongings with {$this->brand}. Real feedback on our storage and packers and movers service in {$this->city}.";
        $data['stats']       = $reviewsMdl->get_stats();
        $data['page']        = 'testimonials';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\testimonials';

        return Template::layout2($data);
    }

    public function privacy(): string
    {
        $data['title']       = "Privacy Policy | {$this->brand} – Storage & Movers in {$this->city}";
        $data['description'] = "How {$this->brand} collects, uses and protects your personal data when you book storage, packers and movers or vehicle shifting in {$this->city}.";
        $data['page']        = 'privacy';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\privacy';

        return Template::layout2($data);
    }

    public function terms(): string
    {
        $data['title']       = "Terms & Conditions | {$this->brand} – Packers & Movers {$this->city}";
        $data['description'] = "Terms for storage, packers and movers and car/bike transport in {$this->city}: quotes, payment, rescheduling, prohibited items and insurance claims.";
        $data['page']        = 'terms';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\terms';

        return Template::layout2($data);
    }
}
