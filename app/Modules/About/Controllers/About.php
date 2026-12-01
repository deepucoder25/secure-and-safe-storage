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
        $data['title']       = "Storage & Moving FAQs | {$this->brand}";
        $data['description'] = "Answers to common questions about storage units, charges, security, transit insurance, booking time and vehicle moving at {$this->brand}, {$this->city}.";
        $data['page']        = 'faqs';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\faqs';

        return Template::layout2($data);
    }

    public function testimonials(): string
    {
        $data['title']       = "Customer Testimonials | {$this->brand}";
        $data['description'] = "Read real testimonials from customers who stored and moved their belongings with {$this->brand}. Rated " . $this->comp['ratingValue'] . "/5 by happy customers in {$this->city}.";
        $data['page']        = 'testimonials';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\testimonials';

        return Template::layout2($data);
    }

    public function privacy(): string
    {
        $data['title']       = "Privacy Policy | {$this->brand}";
        $data['description'] = "Learn how {$this->brand} collects, uses and protects your personal information when you book storage, packing or moving services with us.";
        $data['page']        = 'privacy';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\privacy';

        return Template::layout2($data);
    }

    public function terms(): string
    {
        $data['title']       = "Terms & Conditions | {$this->brand}";
        $data['description'] = "Terms and conditions for storage, packing, moving and vehicle transport services by {$this->brand}, {$this->city}. Please read them before booking.";
        $data['page']        = 'terms';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\terms';

        return Template::layout2($data);
    }
}
