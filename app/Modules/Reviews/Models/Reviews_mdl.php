<?php

namespace Modules\Reviews\Models;

use CodeIgniter\Model;

class Reviews_mdl extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'r_id';
    protected $allowedFields = [
        'b_id', 'name', 'email', 'r_title', 'r_desc', 'r_img', 'stars', 'views', 'status', 'posted_date', 'city', 'admin_reply'
    ];

    public function get_reviews(int $limit = 9, int $offset = 0, $starFilter = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('reviews');
        $builder->where('status', 1);

        if (!empty($starFilter)) {
            $builder->where('stars', (int) $starFilter);
        }

        return $builder->orderBy('r_id', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->getResult();
    }

    public function count_reviews($starFilter = null): int
    {
        $db = \Config\Database::connect();
        $builder = $db->table('reviews');
        $builder->where('status', 1);

        if (!empty($starFilter)) {
            $builder->where('stars', (int) $starFilter);
        }

        return $builder->countAllResults();
    }

    /**
     * Rating summary of visible reviews: average, total and count per star (5 → 1).
     */
    public function get_stats(): array
    {
        $db   = \Config\Database::connect();
        $rows = $db->table('reviews')
            ->select('stars, COUNT(*) AS c')
            ->where('status', 1)
            ->groupBy('stars')
            ->get()
            ->getResult();

        $byStar = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $total  = 0;
        $sum    = 0;
        foreach ($rows as $row) {
            $s = (int) $row->stars;
            if (isset($byStar[$s])) {
                $byStar[$s] = (int) $row->c;
                $total     += (int) $row->c;
                $sum       += $s * (int) $row->c;
            }
        }

        return [
            'total'   => $total,
            'average' => $total ? round($sum / $total, 1) : 0,
            'byStar'  => $byStar,
        ];
    }

    public function insert_review(array $data): bool
    {
        $db = \Config\Database::connect();
        return $db->table('reviews')->insert($data);
    }
}
