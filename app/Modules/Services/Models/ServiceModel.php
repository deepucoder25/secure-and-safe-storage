<?php

namespace Modules\Services\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected array $services = [
        [
            'slug'     => 'household-moving',
            'title'    => 'Household Moving',
            'icon'     => 'fa-house-chimney',
            'desc'     => 'Complete door-to-door home relocation with 5-layer bubble packaging, specialized wardrobe boxes, and careful furniture assembly.',
            'features' => ['Zero damage guarantee', 'Custom crating for glassware', 'Unpacking & rearranging'],
            'meta_title' => 'Household Moving Services in {city}',
            'meta_desc'  => 'Safe home shifting in {city} with multi-layer packing, wardrobe boxes, furniture dismantling and reassembly, and on-time delivery. Free quote.',
        ],
        [
            'slug'     => 'office-relocation',
            'title'    => 'Office Corporate Relocation',
            'icon'     => 'fa-briefcase',
            'desc'     => 'Minimal downtime workplace shifting, server racks handling, modular workstation relocation, and confidential files archiving.',
            'features' => ['Weekend / night shifting', 'IT & server equipment care', 'Project manager assigned'],
            'meta_title' => 'Office Relocation Services in {city}',
            'meta_desc'  => 'Office relocation in {city} with minimal downtime: IT and server handling, workstation shifting and weekend moves managed by a dedicated team.',
        ],
        [
            'slug'     => 'vehicle-transportation',
            'title'    => 'Car & Bike Transportation',
            'icon'     => 'fa-car',
            'desc'     => 'Dedicated enclosed multi-car carriers and customized wooden crating for sports bikes with transit tracking from start to finish.',
            'features' => ['Covered car trailers', 'Pre-transit scratch inspection', 'Doorstep pickup & drop'],
            'meta_title' => 'Car & Bike Transport in {city}',
            'meta_desc'  => 'Safe car and bike transport from {city} in covered carriers with pre-transit inspection and doorstep pickup and drop across India. Get a free quote.',
        ],
        [
            'slug'     => 'warehouse-storage',
            'title'    => 'Warehouse & Storage',
            'icon'     => 'fa-warehouse',
            'desc'     => '24x7 CCTV monitored, moisture-controlled short and long-term storage facilities with flexible monthly billing plans.',
            'features' => ['Pest-controlled space', 'Fire safety equipped', 'Flexible weekly/monthly terms'],
            'meta_title' => 'Secure Storage Units in {city}',
            'meta_desc'  => 'CCTV-monitored, pest-controlled storage units in {city} for household goods, office items and vehicles. Short and long-term plans. Book a unit today.',
        ],
        [
            'slug'     => 'packing-moving',
            'title'    => 'Packing & Moving',
            'icon'     => 'fa-boxes-packing',
            'desc'     => 'Heavy duty double-wall corrugated cartons, air bubble rolls, foam corners, stretch wrap, and edge protectors for total safety.',
            'features' => ['Premium packaging material', 'Labelled item inventory', 'Fragile items specialized box'],
            'meta_title' => 'Packing & Moving Services in {city}',
            'meta_desc'  => 'Expert packing and moving in {city} with double-wall cartons, bubble wrap and labelled inventory for complete safety. Get a free packing quote today.',
        ],
        [
            'slug'     => 'loading-unloading',
            'title'    => 'Loading & Unloading',
            'icon'     => 'fa-truck-ramp-box',
            'desc'     => 'Trained, background-checked ground crew equipped with hydraulic lifters, ramps, dollies, and safety belts for heavy equipment.',
            'features' => ['Hydraulic lifting tools', 'Trained & courteous crew', 'Floor & door frame protection'],
            'meta_title' => 'Loading & Unloading in {city}',
            'meta_desc'  => 'Professional loading and unloading in {city} with hydraulic lifters, ramps and a trained crew. Safe handling of heavy furniture and equipment. Free quote.',
        ],
    ];

    public function getAll(): array
    {
        return $this->services;
    }

    public function getBySlug(string $slug): ?array
    {
        foreach ($this->services as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }
        return null;
    }
}
