<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    /**
     * Single Unified Company Configuration (CI3 $comp format)
     * Ab aapko 2 jagah define karne ki bilkul zaroorat nahi hai.
     * Sirf is EK jagah details change kijiye, pure project (Controller, Views, Header, Footer, Schema) me apply ho jayega!
     */
    public $comp = [
        'company3'      => 'SECURE AND SAFE STORAGE',
        'companydomain' => 'secureandsafestorage.com',
        'phone'         => '+91 97013423117',
        'phonehtml'     => 'href="tel:+9197013423117"',
        'mail'          => 'info@secureandsafestorage.com',
        'mailhtml'      => 'mailto:info@secureandsafestorage.com',
        'replyToMail'   => 'info@secureandsafestorage.com',
        'whatsapp'      => '9197013423117',
        'whatsapphtml'  => 'https://wa.me/9197013423117',
        'address'       => '68/1/1, Rayasandra, Near Hari Priya Lifestyle, Doddanagamangala, Electronic City Phase 2, Bangalore, Karnataka – 560100',
        'address1'      => '68/1/1, Rayasandra, Near Hari Priya Lifestyle, Doddanagamangala',
        'address2'      => 'Electronic City Phase 2, Bangalore, Karnataka – 560100',
        'addressRegion' => 'Bangalore',
        'postalCode'    => '560100',
        'companystate'  => 'Karnataka',
        'themeColor'    => '#0284c7',

        'experience'    => '25+',
        'startYear'     => '1998',

        // Schema / Rich Snippets (Google SEO)
        'sku'           => 'PM28957',
        'mpn'           => 'SPM28957',
        'ratingValue'   => '4.9',
        'ratingCount'   => '39850',
        'datePublished' => '2026-08-02',
        'reviewBody'    => 'Best Packing And Moving Company in India.',
        'reviewperson'  => 'Arshad Ali',

        'tagline'       => 'Safe, Fast & Insured Relocation Services Across India',
        'workingHours'  => 'Mon - Sat: 9:00 AM - 8:00 PM',
        'facebookhtml'  => '#',
        'twitterhtml'   => '#',
        'instagramhtml' => '#',
        'linkedinhtml'  => '#',
        'youtubehtml'   => '#',
    ];

    /**
     * Return exact $comp array
     */
    public function getComp(): array
    {
        return $this->comp;
    }

    /**
     * Dynamic getter: agar koi code $site->name ya $site->phone access kare
     * toh wo bhi isi $this->comp array se dynamically return ho jayega.
     */
    public function __get($key)
    {
        if ($key === 'name') {
            return $this->comp['company3'] ?? '';
        }
        if ($key === 'email') {
            return $this->comp['mail'] ?? '';
        }
        return $this->comp[$key] ?? null;
    }

    public function __isset($key)
    {
        if ($key === 'name') {
            return isset($this->comp['company3']);
        }
        if ($key === 'email') {
            return isset($this->comp['mail']);
        }
        return isset($this->comp[$key]);
    }
}
