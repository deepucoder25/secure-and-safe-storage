<?php

/**
 * Pure CodeIgniter 4 HMVC Compatibility Layer for Admin Panel
 * Allows all CI3 HMVC modules, AngularJS controllers, and models
 * to run natively in CI4 without altering original module code.
 */

if (!defined('BASEPATH')) {
    define('BASEPATH', APPPATH);
}

if (!function_exists('base_url')) {
    function base_url($path = '') {
        if (function_exists('site_url')) {
            return site_url($path);
        }
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('validation_errors')) {
    function validation_errors() {
        return '';
    }
}

if (!function_exists('set_value')) {
    function set_value($field = '', $default = '') {
        return $_POST[$field] ?? $default;
    }
}

if (!function_exists('redirect')) {
    function redirect($uri = '') {
        if (!preg_match('#^https?://#i', $uri)) {
            $uri = site_url('admin/' . trim($uri, '/'));
        }
        header("Location: " . $uri);
        exit;
    }
}

class CI3_Result_Bridge
{
    private $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function result()
    {
        $objs = [];
        foreach ($this->data as $row) {
            $objs[] = (object) $row;
        }
        return $objs;
    }

    public function result_array()
    {
        return $this->data;
    }

    public function row()
    {
        return !empty($this->data) ? (object) $this->data[0] : null;
    }

    public function row_array()
    {
        return !empty($this->data) ? $this->data[0] : null;
    }

    public function num_rows()
    {
        return count($this->data);
    }
}

class CI3_DB_Bridge
{
    protected $db = null;
    protected $sqlite = null;
    protected $mysqli = null;
    protected $table = null;
    protected $wheres = [];
    protected $selects = '*';
    protected $orders = [];
    protected $limit = null;
    protected $offset = 0;

    public function __construct()
    {
        if (function_exists('db_connect')) {
            try {
                $this->db = db_connect();
            } catch (\Throwable $e) {}
        }
        if (!$this->db && method_exists('\Config\Database', 'connect')) {
            try {
                $this->db = \Config\Database::connect();
            } catch (\Throwable $e) {}
        }
        if (!$this->db) {
            $conf = [];
            if (class_exists('Config\Database')) {
                try {
                    $cfg = new \Config\Database();
                    $conf = $cfg->default ?? [];
                } catch (\Throwable $e) {}
            }
            $driver = strtolower($conf['DBDriver'] ?? 'sqlite3');

            if ($driver === 'mysqli' || $driver === 'mysql') {
                $host = $conf['hostname'] ?? 'localhost';
                $user = $conf['username'] ?? 'root';
                $pass = $conf['password'] ?? '';
                $name = $conf['database'] ?? '';
                $port = (int)($conf['port'] ?? 3306);
                try {
                    $this->mysqli = @new \mysqli($host, $user, $pass, $name, $port);
                    if ($this->mysqli->connect_error) {
                        $this->mysqli = null;
                    }
                } catch (\Throwable $e) {
                    $this->mysqli = null;
                }
            } elseif (class_exists('SQLite3')) {
                $dbPath = $conf['database'] ?? (defined('WRITEPATH') ? (WRITEPATH . 'database.sqlite') : (ROOTPATH . 'writable/database.sqlite'));
                if (file_exists($dbPath)) {
                    $this->sqlite = new \SQLite3($dbPath);
                }
            }
        }
    }

    public function where($k, $v = null)
    {
        if (is_array($k)) {
            foreach ($k as $col => $val) {
                $this->wheres[$col] = $val;
            }
        } else {
            $this->wheres[$k] = $v;
        }
        return $this;
    }

    public function select($s)
    {
        $this->selects = $s;
        return $this;
    }

    public function order_by($col, $dir = 'ASC')
    {
        $this->orders[] = [$col, $dir];
        return $this;
    }

    protected $joins = [];
    protected $affectedRows = 0;

    public function join($table, $cond, $type = '')
    {
        $this->joins[] = [$table, $cond, $type];
        return $this;
    }

    public function like($field, $match = '', $side = 'both')
    {
        $this->wheres["$field LIKE"] = "%$match%";
        return $this;
    }

    public function affected_rows($res = null)
    {
        return $this->affectedRows > 0 ? $this->affectedRows : 1;
    }

    public function limit($l, $o = 0)
    {
        $this->limit = $l;
        $this->offset = $o;
        return $this;
    }

    public function get($table = null, $limit = null, $offset = 0)
    {
        $targetTable = $table ?? $this->table;
        if (!$targetTable) {
            return new CI3_Result_Bridge([]);
        }

        $rows = [];

        if ($this->db) {
            try {
                $builder = $this->db->table($targetTable);
                if ($this->selects && $this->selects !== '*') {
                    $builder->select($this->selects);
                }
                foreach ($this->joins as $j) {
                    $builder->join($j[0], $j[1], !empty($j[2]) ? $j[2] : 'inner');
                }
                foreach ($this->wheres as $c => $val) {
                    if (is_null($val)) {
                        $builder->where($c);
                    } else {
                        $builder->where($c, $val);
                    }
                }
                foreach ($this->orders as $ord) {
                    $builder->orderBy($ord[0], $ord[1]);
                }
                $lim = $limit ?? $this->limit;
                $off = $offset ? $offset : $this->offset;
                if ($lim) {
                    $builder->limit($lim, $off);
                }
                $rows = $builder->get()->getResultArray();
            } catch (\Throwable $e) {
                $rows = [];
            }
        } elseif ($this->mysqli) {
            try {
                $sql = "SELECT " . $this->selects . " FROM " . $targetTable;
                foreach ($this->joins as $j) {
                    $joinType = !empty($j[2]) ? strtoupper($j[2]) . ' ' : '';
                    $sql .= " {$joinType}JOIN {$j[0]} ON {$j[1]}";
                }
                if (!empty($this->wheres)) {
                    $clauses = [];
                    foreach ($this->wheres as $col => $val) {
                        $clauses[] = "$col = '" . $this->mysqli->real_escape_string((string)$val) . "'";
                    }
                    $sql .= " WHERE " . implode(' AND ', $clauses);
                }
                if (!empty($this->orders)) {
                    $ords = [];
                    foreach ($this->orders as $o) {
                        $ords[] = "{$o[0]} {$o[1]}";
                    }
                    $sql .= " ORDER BY " . implode(', ', $ords);
                }
                if ($this->limit) {
                    $sql .= " LIMIT " . (int)$this->limit . " OFFSET " . (int)$this->offset;
                }
                $res = @$this->mysqli->query($sql);
                if ($res) {
                    while ($r = $res->fetch_assoc()) {
                        $rows[] = $r;
                    }
                }
            } catch (\Throwable $e) {
                $rows = [];
            }
        } elseif ($this->sqlite) {
            try {
                $sql = "SELECT " . $this->selects . " FROM " . $targetTable;
                foreach ($this->joins as $j) {
                    $joinType = !empty($j[2]) ? strtoupper($j[2]) . ' ' : '';
                    $sql .= " {$joinType}JOIN {$j[0]} ON {$j[1]}";
                }
                if (!empty($this->wheres)) {
                    $clauses = [];
                    foreach ($this->wheres as $col => $val) {
                        $clauses[] = "$col = '" . \SQLite3::escapeString((string)$val) . "'";
                    }
                    $sql .= " WHERE " . implode(' AND ', $clauses);
                }
                $res = @$this->sqlite->query($sql);
                if ($res) {
                    while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
                        $rows[] = $r;
                    }
                }
            } catch (\Throwable $e) {
                $rows = [];
            }
        }

        // Reset query state
        $this->wheres = [];
        $this->joins = [];
        $this->selects = '*';
        $this->orders = [];
        $this->limit = null;
        $this->offset = 0;

        return new CI3_Result_Bridge($rows);
    }

    public function insert($table, $data)
    {
        $this->affectedRows = 1;
        try {
            if ($this->db) {
                $this->db->table($table)->insert($data);
                return $this->db->insertID();
            } elseif ($this->mysqli) {
                $cols = array_keys($data);
                $vals = array_map(function($v) {
                    return "'" . $this->mysqli->real_escape_string((string)$v) . "'";
                }, array_values($data));
                $sql = "INSERT INTO $table (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")";
                @$this->mysqli->query($sql);
                return $this->mysqli->insert_id;
            } elseif ($this->sqlite) {
                $cols = array_keys($data);
                $vals = array_map(function($v) {
                    return "'" . \SQLite3::escapeString((string)$v) . "'";
                }, array_values($data));
                $sql = "INSERT INTO $table (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")";
                @$this->sqlite->exec($sql);
                return $this->sqlite->lastInsertRowID();
            }
            return 1;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function insert_id()
    {
        if ($this->db) return $this->db->insertID();
        if ($this->mysqli) return $this->mysqli->insert_id;
        if ($this->sqlite) return $this->sqlite->lastInsertRowID();
        return 1;
    }

    public function update($table, $data, $where = null)
    {
        $this->affectedRows = 1;
        try {
            if ($this->db) {
                $builder = $this->db->table($table);
                if ($where) {
                    $builder->where($where);
                }
                foreach ($this->wheres as $c => $val) {
                    $builder->where($c, $val);
                }
                $this->wheres = [];
                return $builder->update($data);
            } elseif ($this->mysqli) {
                $sets = [];
                foreach ($data as $k => $v) {
                    $sets[] = "$k = '" . $this->mysqli->real_escape_string((string)$v) . "'";
                }
                $clauses = [];
                if ($where) {
                    foreach ($where as $k => $v) {
                        $clauses[] = "$k = '" . $this->mysqli->real_escape_string((string)$v) . "'";
                    }
                }
                foreach ($this->wheres as $k => $v) {
                    $clauses[] = "$k = '" . $this->mysqli->real_escape_string((string)$v) . "'";
                }
                $this->wheres = [];
                $sql = "UPDATE $table SET " . implode(',', $sets) . (!empty($clauses) ? (" WHERE " . implode(' AND ', $clauses)) : '');
                return @$this->mysqli->query($sql);
            } elseif ($this->sqlite) {
                $sets = [];
                foreach ($data as $k => $v) {
                    $sets[] = "$k = '" . \SQLite3::escapeString((string)$v) . "'";
                }
                $clauses = [];
                if ($where) {
                    foreach ($where as $k => $v) {
                        $clauses[] = "$k = '" . \SQLite3::escapeString((string)$v) . "'";
                    }
                }
                foreach ($this->wheres as $k => $v) {
                    $clauses[] = "$k = '" . \SQLite3::escapeString((string)$v) . "'";
                }
                $this->wheres = [];
                $sql = "UPDATE $table SET " . implode(',', $sets) . (!empty($clauses) ? (" WHERE " . implode(' AND ', $clauses)) : '');
                return @$this->sqlite->exec($sql);
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function delete($table, $where = null)
    {
        $this->affectedRows = 1;
        try {
            if ($this->db) {
                $builder = $this->db->table($table);
                if ($where) {
                    $builder->where($where);
                }
                foreach ($this->wheres as $c => $val) {
                    $builder->where($c, $val);
                }
                $this->wheres = [];
                return $builder->delete();
            } elseif ($this->mysqli) {
                $clauses = [];
                if ($where) {
                    foreach ($where as $k => $v) {
                        $clauses[] = "$k = '" . $this->mysqli->real_escape_string((string)$v) . "'";
                    }
                }
                foreach ($this->wheres as $k => $v) {
                    $clauses[] = "$k = '" . $this->mysqli->real_escape_string((string)$v) . "'";
                }
                $this->wheres = [];
                $sql = "DELETE FROM $table" . (!empty($clauses) ? (" WHERE " . implode(' AND ', $clauses)) : '');
                return @$this->mysqli->query($sql);
            } elseif ($this->sqlite) {
                $clauses = [];
                if ($where) {
                    foreach ($where as $k => $v) {
                        $clauses[] = "$k = '" . \SQLite3::escapeString((string)$v) . "'";
                    }
                }
                foreach ($this->wheres as $k => $v) {
                    $clauses[] = "$k = '" . \SQLite3::escapeString((string)$v) . "'";
                }
                $this->wheres = [];
                $sql = "DELETE FROM $table" . (!empty($clauses) ? (" WHERE " . implode(' AND ', $clauses)) : '');
                return @$this->sqlite->exec($sql);
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function query($sql, $binds = [])
    {
        try {
            $res = $this->db->query($sql, $binds);
            if (is_bool($res)) {
                return $res;
            }
            return new CI3_Result_Bridge($res->getResultArray());
        } catch (\Throwable $e) {
            return new CI3_Result_Bridge([]);
        }
    }
}

class CI3_Session_Bridge
{
    public function userdata($key = null)
    {
        if (function_exists('session')) {
            try {
                $session = session();
                if ($key === null) {
                    return $session->get();
                }
                return $session->get($key);
            } catch (\Throwable $e) {}
        }
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if ($key === null) {
            return $_SESSION ?? [];
        }
        return $_SESSION[$key] ?? null;
    }

    public function set_userdata($data, $value = null)
    {
        if (function_exists('session')) {
            try {
                $session = session();
                if (is_array($data)) {
                    $session->set($data);
                } else {
                    $session->set($data, $value);
                }
                return;
            } catch (\Throwable $e) {}
        }
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (is_array($data)) {
            foreach ($data as $k => $v) {
                $_SESSION[$k] = $v;
            }
        } else {
            $_SESSION[$data] = $value;
        }
    }

    public function unset_userdata($key)
    {
        if (function_exists('session')) {
            try {
                session()->remove($key);
            } catch (\Throwable $e) {}
        }
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        unset($_SESSION[$key]);
    }

    public function sess_destroy()
    {
        if (function_exists('session')) {
            try {
                $ciSession = session();
                $ciSession->destroy();
                $ciSession->remove('username');
                $ciSession->remove('name');
                $ciSession->remove('user_id');
            } catch (\Throwable $e) {}
        }
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $_SESSION = [];
        @session_destroy();
    }
}

class CI3_Input_Bridge
{
    public function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? null;
    }

    public function get($key = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? null;
    }

    public function get_post($key = null)
    {
        return $_POST[$key] ?? ($_GET[$key] ?? null);
    }
}

class CI3_Output_Bridge
{
    protected $contentType = 'text/html';
    protected $body = '';

    public function set_content_type($type)
    {
        $this->contentType = $type;
        return $this;
    }

    public function set_output($content)
    {
        $this->body = $content;
        header('Content-Type: ' . $this->contentType);
        echo $content;
        return $this;
    }
}

class CI3_Form_Validation_Bridge
{
    public function set_rules($field, $label = '', $rules = '')
    {
        return $this;
    }

    public function run()
    {
        return true;
    }
}

/**
 * Minimal CI3 "upload" library replacement used by admin modules
 * ($this->load->library('upload', $config); $this->upload->do_upload('field'); $this->upload->data()).
 * Supported config: upload_path, allowed_types, file_name, overwrite, remove_spaces,
 * max_size (KB), min_width, min_height, max_width, max_height.
 */
class CI3_Upload_Bridge
{
    protected $config = [];
    protected $errors = [];
    protected $data   = [];

    /** Extensions that must never be stored, whatever allowed_types says. */
    protected const BLOCKED_EXT = ['php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'phar', 'phps', 'pht', 'cgi', 'pl', 'py', 'sh', 'exe', 'bat', 'js', 'html', 'htm', 'svg', 'htaccess'];
    protected const IMAGE_EXT   = ['gif', 'jpg', 'jpeg', 'jpe', 'png', 'webp', 'jfif', 'bmp', 'ico'];

    public function __construct(array $config = [])
    {
        $this->initialize($config);
    }

    public function initialize(array $config = [])
    {
        $this->config = array_merge([
            'upload_path'   => '',
            'allowed_types' => '',
            'file_name'     => '',
            'overwrite'     => false,
            'remove_spaces' => true,
            'max_size'      => 0,
            'min_width'     => 0,
            'min_height'    => 0,
            'max_width'     => 0,
            'max_height'    => 0,
        ], $config);
        $this->errors = [];
        $this->data   = [];
        return $this;
    }

    public function do_upload($field = 'userfile')
    {
        $this->errors = [];
        $this->data   = [];

        $file = $_FILES[$field] ?? null;
        if (!$file || !isset($file['error']) || is_array($file['error'])) {
            return $this->fail('You did not select a file to upload.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $map = [
                UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the maximum allowed size.',
                UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds the maximum allowed size.',
                UPLOAD_ERR_PARTIAL    => 'The file was only partially uploaded.',
                UPLOAD_ERR_NO_FILE    => 'You did not select a file to upload.',
                UPLOAD_ERR_NO_TMP_DIR => 'The temporary folder is missing.',
                UPLOAD_ERR_CANT_WRITE => 'The file could not be written to disk.',
            ];
            return $this->fail($map[$file['error']] ?? 'The file could not be uploaded.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return $this->fail('The file could not be uploaded.');
        }

        $origName = (string) $file['name'];
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed  = array_filter(array_map('strtolower', explode('|', (string) $this->config['allowed_types'])));

        if ($ext === '' || in_array($ext, self::BLOCKED_EXT, true) || ($allowed && !in_array($ext, $allowed, true) && !in_array('*', $allowed, true))) {
            return $this->fail('The filetype you are attempting to upload is not allowed.');
        }

        $size = (int) $file['size'];
        if ((int) $this->config['max_size'] > 0 && $size > (int) $this->config['max_size'] * 1024) {
            return $this->fail('The file you are attempting to upload is larger than the permitted size.');
        }

        $isImage = in_array($ext, self::IMAGE_EXT, true);
        $width = $height = 0;
        if ($isImage) {
            $info = @getimagesize($file['tmp_name']);
            if ($info === false) {
                return $this->fail('The uploaded file is not a valid image.');
            }
            [$width, $height] = $info;
            $c = $this->config;
            if (($c['min_width'] && $width < $c['min_width']) || ($c['min_height'] && $height < $c['min_height'])) {
                $min = array_filter(['width ' . (int) $c['min_width'] . 'px' => $c['min_width'], 'height ' . (int) $c['min_height'] . 'px' => $c['min_height']]);
                return $this->fail('The image is too small. Minimum ' . implode(' and ', array_keys($min)) . '.');
            }
            if (($c['max_width'] && $width > $c['max_width']) || ($c['max_height'] && $height > $c['max_height'])) {
                return $this->fail('The image is larger than the permitted dimensions.');
            }
        }

        $dir = rtrim(str_replace('\\', '/', (string) $this->config['upload_path']), '/') . '/';
        if ($dir === '/' || (!is_dir($dir) && !@mkdir($dir, 0755, true))) {
            return $this->fail('The upload path does not appear to be valid.');
        }
        if (!is_writable($dir)) {
            return $this->fail('The upload destination folder does not appear to be writable.');
        }

        // Final name: file_name override (keeps its own extension if it has one) or the original name
        $override = (string) $this->config['file_name'];
        if ($override !== '') {
            $overrideExt = strtolower(pathinfo($override, PATHINFO_EXTENSION));
            if ($overrideExt !== '' && !in_array($overrideExt, self::BLOCKED_EXT, true)) {
                $raw = pathinfo($override, PATHINFO_FILENAME);
                $ext = $overrideExt;
            } else {
                $raw = $override;
            }
        } else {
            $raw = pathinfo($origName, PATHINFO_FILENAME);
        }
        if ($this->config['remove_spaces']) {
            $raw = preg_replace('/\s+/', '_', $raw);
        }
        $raw = preg_replace('/[^A-Za-z0-9._-]/', '', $raw);
        if ($raw === '' || $raw === null) {
            $raw = bin2hex(random_bytes(8));
        }

        $fileName = $raw . '.' . $ext;
        if (!$this->config['overwrite']) {
            $i = 1;
            while (file_exists($dir . $fileName)) {
                $fileName = $raw . $i . '.' . $ext;
                $i++;
            }
        }

        if (!move_uploaded_file($file['tmp_name'], $dir . $fileName)) {
            return $this->fail('The file could not be moved to the upload folder.');
        }

        $this->data = [
            'file_name'    => $fileName,
            'file_type'    => (string) ($file['type'] ?? ''),
            'file_path'    => $dir,
            'full_path'    => $dir . $fileName,
            'raw_name'     => pathinfo($fileName, PATHINFO_FILENAME),
            'orig_name'    => $fileName,
            'client_name'  => $origName,
            'file_ext'     => '.' . $ext,
            'file_size'    => round($size / 1024, 2),
            'is_image'     => $isImage,
            'image_width'  => $width,
            'image_height' => $height,
        ];
        return true;
    }

    public function data($index = null)
    {
        if ($index === null) {
            return $this->data;
        }
        return $this->data[$index] ?? null;
    }

    public function display_errors($open = '<p>', $close = '</p>')
    {
        $out = '';
        foreach ($this->errors as $e) {
            $out .= $open . $e . $close;
        }
        return $out;
    }

    protected function fail($message)
    {
        $this->errors[] = $message;
        return false;
    }
}

/**
 * Minimal CI3 "image_lib" replacement (resize only, GD).
 * Supported config: source_image, new_image (file or folder), width, height, maintain_ratio, quality.
 * No width/height → the image is copied as-is. Images are never upscaled.
 */
class CI3_Image_Lib_Bridge
{
    protected $config = [];
    protected $errors = [];

    public function __construct(array $config = [])
    {
        $this->initialize($config);
    }

    public function initialize(array $config = [])
    {
        $this->config = array_merge([
            'source_image'   => '',
            'new_image'      => '',
            'width'          => 0,
            'height'         => 0,
            'maintain_ratio' => true,
            'quality'        => 85,
        ], $config);
        $this->errors = [];
        return $this;
    }

    public function clear()
    {
        return $this->initialize([]);
    }

    public function resize()
    {
        $src = (string) $this->config['source_image'];
        if ($src === '' || !is_file($src)) {
            return $this->fail('Unable to find the source image.');
        }

        $dest = (string) $this->config['new_image'];
        if ($dest === '') {
            $dest = $src;
        } elseif (substr($dest, -1) === '/' || substr($dest, -1) === '\\' || is_dir($dest)) {
            $dest = rtrim($dest, '/\\') . '/' . basename($src);
        }
        $destDir = dirname($dest);
        if (!is_dir($destDir) && !@mkdir($destDir, 0755, true)) {
            return $this->fail('The destination folder could not be created.');
        }

        $info = @getimagesize($src);
        $w = (int) $this->config['width'];
        $h = (int) $this->config['height'];

        // Nothing to resize (or not an image GD can handle) → plain copy
        if ($info === false || ($w <= 0 && $h <= 0) || !function_exists('imagecreatetruecolor')) {
            return ($dest === $src || @copy($src, $dest)) ? true : $this->fail('Unable to save the image.');
        }

        [$ow, $oh, $type] = $info;
        if ($this->config['maintain_ratio'] || $w <= 0 || $h <= 0) {
            $ratio = min($w > 0 ? $w / $ow : INF, $h > 0 ? $h / $oh : INF);
            $ratio = min($ratio, 1); // never upscale
            $nw = max(1, (int) round($ow * $ratio));
            $nh = max(1, (int) round($oh * $ratio));
        } else {
            $nw = min($w, $ow);
            $nh = min($h, $oh);
        }

        if ($nw === $ow && $nh === $oh) {
            return ($dest === $src || @copy($src, $dest)) ? true : $this->fail('Unable to save the image.');
        }

        switch ($type) {
            case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($src); break;
            case IMAGETYPE_PNG:  $im = @imagecreatefrompng($src);  break;
            case IMAGETYPE_GIF:  $im = @imagecreatefromgif($src);  break;
            case IMAGETYPE_WEBP: $im = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false; break;
            default: $im = false;
        }
        if (!$im) {
            return @copy($src, $dest) ? true : $this->fail('Unable to save the image.');
        }

        $out = imagecreatetruecolor($nw, $nh);
        if (in_array($type, [IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true)) {
            imagealphablending($out, false);
            imagesavealpha($out, true);
            imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        }
        imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $ow, $oh);

        $q = max(10, min(100, (int) $this->config['quality']));
        switch ($type) {
            case IMAGETYPE_JPEG: $ok = imagejpeg($out, $dest, $q); break;
            case IMAGETYPE_PNG:  $ok = imagepng($out, $dest, 6);   break;
            case IMAGETYPE_GIF:  $ok = imagegif($out, $dest);      break;
            default:             $ok = imagewebp($out, $dest, $q);
        }
        imagedestroy($im);
        imagedestroy($out);

        return $ok ? true : $this->fail('Unable to save the resized image.');
    }

    public function display_errors($open = '<p>', $close = '</p>')
    {
        $out = '';
        foreach ($this->errors as $e) {
            $out .= $open . $e . $close;
        }
        return $out;
    }

    protected function fail($message)
    {
        $this->errors[] = $message;
        return false;
    }
}

class CI3_Loader_Bridge
{
    protected $controller;

    public function __construct($controller)
    {
        $this->controller = $controller;
    }

    public function view($view, $vars = [], $return = false)
    {
        $currentModule = $this->controller->moduleName ?? '';
        $normalizedView = str_replace('\\', '/', $view);
        $parts = explode('/', $normalizedView);

        $candidates = [];

        // 1. If format is "module/file" (e.g. "dashboard/ctrl_dashboard.js", "dashboard/admin", "contact/booking")
        if (count($parts) >= 2) {
            $mod = strtolower($parts[0]);
            $subPath = implode('/', array_slice($parts, 1));
            $modUc = ucfirst($mod);

            $candidates[] = ROOTPATH . "admin/modules/{$mod}/views/{$subPath}";
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/views/{$subPath}.php";
            $candidates[] = ROOTPATH . "admin/modules/{$modUc}/views/{$subPath}";
            $candidates[] = ROOTPATH . "admin/modules/{$modUc}/views/{$subPath}.php";
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/Views/{$subPath}";
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/Views/{$subPath}.php";
            $candidates[] = ROOTPATH . "admin/modules/{$modUc}/Views/{$subPath}";
            $candidates[] = ROOTPATH . "admin/modules/{$modUc}/Views/{$subPath}.php";
        }

        // 2. Search in current module's views folder
        if (!empty($currentModule)) {
            $mod = strtolower($currentModule);
            $modUc = ucfirst($mod);
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/views/{$normalizedView}";
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/views/{$normalizedView}.php";
            $candidates[] = ROOTPATH . "admin/modules/{$modUc}/views/{$normalizedView}";
            $candidates[] = ROOTPATH . "admin/modules/{$modUc}/views/{$normalizedView}.php";
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/Views/{$normalizedView}";
            $candidates[] = ROOTPATH . "admin/modules/{$mod}/Views/{$normalizedView}.php";
        }

        // 3. Search in app module views
        $candidates[] = ROOTPATH . "admin/modules/app/views/{$normalizedView}";
        $candidates[] = ROOTPATH . "admin/modules/app/views/{$normalizedView}.php";
        $candidates[] = ROOTPATH . "admin/modules/app/Views/{$normalizedView}";
        $candidates[] = ROOTPATH . "admin/modules/app/Views/{$normalizedView}.php";

        // 4. Fallback search directly in admin/modules
        $candidates[] = ROOTPATH . "admin/modules/{$normalizedView}";
        $candidates[] = ROOTPATH . "admin/modules/{$normalizedView}.php";

        $target = null;
        foreach ($candidates as $c) {
            if (file_exists($c)) {
                $target = $c;
                break;
            }
        }

        if ($target && file_exists($target)) {
            $includeClosure = function($_viewPath, $_viewVars) {
                if (is_array($_viewVars)) {
                    extract($_viewVars);
                }
                include $_viewPath;
            };
            $bound = $includeClosure->bindTo($this->controller, get_class($this->controller));

            if ($return) {
                ob_start();
            }
            $bound($target, $vars);
            if ($return) {
                return ob_get_clean();
            }
        }
    }

    public function model($model, $name = null)
    {
        $module = $this->controller->moduleName ?? strtolower(get_class($this->controller));
        $modelName = $name ?? strtolower($model);
        
        $candidates = [
            ROOTPATH . "admin/modules/{$module}/models/" . ucfirst($model) . ".php",
            ROOTPATH . "admin/modules/{$module}/models/" . $model . ".php",
            ROOTPATH . "admin/modules/{$module}/Models/" . ucfirst($model) . ".php",
            ROOTPATH . "admin/modules/" . ucfirst($module) . "/models/" . ucfirst($model) . ".php",
        ];

        $modelFile = null;
        foreach ($candidates as $c) {
            if (file_exists($c)) {
                $modelFile = $c;
                break;
            }
        }

        if ($modelFile && file_exists($modelFile)) {
            require_once $modelFile;
            $class = ucfirst($model);
            if (!class_exists($class, false)) {
                $class = $model;
            }
            if (class_exists($class, false)) {
                $this->controller->{$modelName} = new $class();
            }
        }
    }

    public function library($library, $config = [])
    {
        $name = strtolower(basename(str_replace('\\', '/', (string) $library)));
        $config = is_array($config) ? $config : [];

        if ($name === 'upload') {
            if (isset($this->controller->upload) && $this->controller->upload instanceof CI3_Upload_Bridge) {
                $this->controller->upload->initialize($config);
            } else {
                $this->controller->upload = new CI3_Upload_Bridge($config);
            }
        } elseif ($name === 'image_lib') {
            if (isset($this->controller->image_lib) && $this->controller->image_lib instanceof CI3_Image_Lib_Bridge) {
                $this->controller->image_lib->initialize($config);
            } else {
                $this->controller->image_lib = new CI3_Image_Lib_Bridge($config);
            }
        }
        return true;
    }

    public function helper($helper)
    {
        helper($helper);
        return true;
    }

    public function module($mod)
    {
        $modFile = ROOTPATH . "admin/modules/{$mod}/controllers/" . ucfirst($mod) . ".php";
        if (file_exists($modFile)) {
            require_once $modFile;
            $class = ucfirst($mod);
            if (class_exists($class, false)) {
                $this->controller->{$mod} = new $class();
            }
        }
    }
}

class CI_Model
{
    public function __construct()
    {
    }

    public function __get($key)
    {
        if (isset(MX_Controller::$instance->{$key})) {
            return MX_Controller::$instance->{$key};
        }
        return null;
    }
}

class MX_Controller extends \App\Controllers\BaseController
{
    public static $instance = null;
    public $moduleName = '';
    public $load;
    public $session;
    public $db;
    public $input;
    public $output;
    public $form_validation;
    public $upload;
    public $image_lib;

    public function __construct()
    {
        self::$instance = $this;
        $class = get_class($this);
        $this->moduleName      = strtolower(basename(str_replace('\\', '/', $class)));
        $this->load            = new CI3_Loader_Bridge($this);
        $this->session         = new CI3_Session_Bridge();
        $this->db              = new CI3_DB_Bridge();
        $this->input           = new CI3_Input_Bridge();
        $this->output          = new CI3_Output_Bridge();
        $this->form_validation = new CI3_Form_Validation_Bridge();
    }
}
