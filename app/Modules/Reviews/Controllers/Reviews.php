<?php

namespace Modules\Reviews\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;
use Modules\Reviews\Models\Reviews_mdl;

class Reviews extends BaseController
{
    public function index(): string
    {
        $starFilter = (int) $this->request->getGet('star');
        $starFilter = ($starFilter >= 1 && $starFilter <= 5) ? $starFilter : null;
        $offset  = max(0, (int) ($this->request->getGet('per_page') ?? 0));
        $perPage = 8;

        $reviewsMdl = new Reviews_mdl();
        $totalRows = $reviewsMdl->count_reviews($starFilter);
        $reviews = $reviewsMdl->get_reviews($perPage, $offset, $starFilter);
        $data['stats'] = $reviewsMdl->get_stats();

        $data['title']       = "Customer Reviews & Ratings | {$this->brand}";
        $data['description'] = "Read genuine customer reviews and ratings for {$this->brand}. See what customers say about our storage, packing and moving services in {$this->city}.";
        $data['page']        = 'reviews';
        $data['module']      = 'reviews';
        $data['reviews']     = $reviews;
        $data['total_rows']  = $totalRows;
        $data['per_page']    = $perPage;
        $data['offset']      = $offset;
        $data['star_filter'] = $starFilter;
        $data['view_file']   = 'Modules\Reviews\Views\reviews';

        return Template::layout2($data);
    }

    public function submit()
    {
        if ($this->request->getMethod() === 'POST' || $this->request->getMethod() === 'post') {
            $name    = trim($this->request->getPost('name') ?? '');
            $email   = strtolower(trim($this->request->getPost('email') ?? ''));
            $city    = trim($this->request->getPost('city') ?? ($this->request->getPost('title') ?? ''));
            $desc    = trim($this->request->getPost('review') ?? ($this->request->getPost('desc') ?? ''));
            $stars   = (int) ($this->request->getPost('rating') ?? ($this->request->getPost('stars') ?? 5));
            if ($stars < 1 || $stars > 5) $stars = 5;

            $isAjax = $this->request->isAJAX() 
                || $this->request->getPost('ajax') == '1' 
                || $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest';

            if (empty($name) || empty($email) || empty($desc) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $err = 'Name, a valid email, and review experience are required.';
                if ($isAjax) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $err]);
                }
                session()->setFlashdata('error', $err);
                return redirect()->to(site_url('reviews'));
            }

            $db = \Config\Database::connect();
            $existing = $db->table('reviews')->where('LOWER(email)', $email)->countAllResults();
            if ($existing > 0) {
                $err = 'You have already submitted a review with this email address.';
                if ($isAjax) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $err]);
                }
                session()->setFlashdata('error', $err);
                return redirect()->to(site_url('reviews'));
            }

            // Handle optional image uploads (images only: real MIME check, fixed extension, max 3 files × 5 MB)
            $uploadedImages = [];
            $allowedMimes   = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            $files = $this->request->getFiles();
            if (!empty($files['review_images'])) {
                $uploadPath = FCPATH . 'assets/images/reviews/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $images = is_array($files['review_images']) ? $files['review_images'] : [$files['review_images']];
                foreach (array_slice($images, 0, 3) as $img) {
                    if (!$img || !$img->isValid() || $img->hasMoved()) {
                        continue;
                    }
                    $mime = $img->getMimeType(); // detected from file contents, not the browser
                    if (!isset($allowedMimes[$mime]) || $img->getSize() > 5 * 1024 * 1024 || @getimagesize($img->getTempName()) === false) {
                        continue;
                    }
                    $newName = bin2hex(random_bytes(12)) . '.' . $allowedMimes[$mime];
                    $img->move($uploadPath, $newName);
                    $uploadedImages[] = 'assets/images/reviews/' . $newName;
                }
            }

            $reviewData = [
                'b_id'        => 0,
                'name'        => $name,
                'email'       => $email,
                'r_title'     => $city,
                'city'        => $city,
                'r_desc'      => $desc,
                'r_img'       => implode(',', $uploadedImages),
                'stars'       => $stars,
                'views'       => 0,
                'status'      => 1, // Auto-approve
                'posted_date' => date('Y-m-d H:i:s')
            ];

            $reviewsMdl = new Reviews_mdl();
            $reviewsMdl->insert_review($reviewData);

            if ($isAjax) {
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Thank you! Your review has been submitted successfully.',
                    'review'  => [
                        'name'   => $name,
                        'email'  => $email,
                        'city'   => $city,
                        'r_desc' => $desc,
                        'stars'  => $stars
                    ]
                ]);
            }

            session()->setFlashdata('success', 'Thank you! Your review has been submitted successfully.');
            return redirect()->to(site_url('reviews'));
        }

        return redirect()->to(site_url('reviews'));
    }

    public function single($id = 0): string
    {
        $db = \Config\Database::connect();
        $review = $db->table('reviews')
            ->where('r_id', (int) $id)
            ->where('status', 1)
            ->get()
            ->getRow();

        if (!$review) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['title']       = "Review by " . $review->name . " | {$this->brand}";
        $data['description'] = rtrim(mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags((string) $review->r_desc))), 0, 158, '…'));
        $data['page']        = 'single-review';
        $data['module']      = 'reviews';
        $data['review']      = $review;
        $data['view_file']   = 'Modules\Reviews\Views\single_review';

        return Template::layout2($data);
    }
}
