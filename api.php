<?php
// api.php — Hello Reviews backend
declare(strict_types=1);

// ---- CONFIG: fill these in yourself, do NOT commit this file to git ----
const DB_HOST = 'localhost';
const DB_USER = 'adadslc1_admin';
const DB_PASS = 'Ftp@2026';   // change it first!
const DB_NAME = 'adadslc1_helloreviews';

// Secret for the admin-only email export. Change to a long random string.
const EXPORT_SECRET = 'CHANGE_ME_TO_A_LONG_RANDOM_STRING';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function respond(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $msg, int $code = 400): void {
    respond(['ok' => false, 'error' => $msg], $code);
}

function token(): string {
    $t = $_SERVER['HTTP_X_VISITOR_TOKEN'] ?? '';
    if (!preg_match('/^[a-f0-9\-]{36}$/i', $t)) {
        fail('Missing or invalid visitor token', 401);
    }
    return strtolower($t);
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$raw    = file_get_contents('php://input');
$body   = $raw ? json_decode($raw, true) : [];

if (!is_array($body)) $body = [];

try {
    switch ($action) {

        // ---------- READ: list all reviews (public — email NEVER included) ----------
        case 'list': {
            $rows = db()->query(
                'SELECT id, name, product, category, rating, title, text,
                        helpful, is_sample, created_at AS date
                 FROM reviews
                 ORDER BY created_at DESC'
            )->fetchAll();

            foreach ($rows as &$r) {
                $r['rating']  = (int)$r['rating'];
                $r['helpful'] = (int)$r['helpful'];
                $r['sample']  = (bool)$r['is_sample'];
                unset($r['is_sample']);
            }
            respond(['ok' => true, 'reviews' => $rows]);
        }

        // ---------- CREATE: new review (email saved but never returned) ----------
        case 'create': {
            $name     = trim($body['name']     ?? '');
            $email    = trim($body['email']    ?? '');
            $product  = trim($body['product']  ?? '');
            $category = trim($body['category'] ?? '');
            $title    = trim($body['title']    ?? '');
            $text     = trim($body['text']     ?? '');
            $rating   = (int)($body['rating']  ?? 0);

            if ($name === '' || strlen($name) > 50)         fail('Invalid name');
            if ($email === '' || strlen($email) > 120)      fail('Invalid email');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Invalid email format');
            if ($product === '' || strlen($product) > 80)   fail('Invalid product');
            if ($title === '' || strlen($title) > 80)       fail('Invalid title');
            if (strlen($text) < 20 || strlen($text) > 700)  fail('Review must be 20–700 characters');
            if ($rating < 1 || $rating > 5)                 fail('Rating must be 1–5');

            $allowed = ['Technology','Home & Living','Fashion & Outdoors','Food & Lifestyle','Services'];
            if (!in_array($category, $allowed, true))       fail('Invalid category');

            // simple spam guard: max 5 reviews per IP per hour
            $ipHash = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
            $recent = db()->prepare(
                'SELECT COUNT(*) FROM reviews WHERE ip_hash = ? AND created_at > (NOW() - INTERVAL 1 HOUR)'
            );
            $recent->execute([$ipHash]);
            if ((int)$recent->fetchColumn() >= 5) fail('Too many reviews, please try later', 429);

            $id = 'user-' . bin2hex(random_bytes(8));
            $stmt = db()->prepare(
                'INSERT INTO reviews (id, name, email, product, category, rating, title, text, ip_hash)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$id, $name, $email, $product, $category, $rating, $title, $text, $ipHash]);

            $row = db()->prepare(
                'SELECT id, name, product, category, rating, title, text,
                        helpful, is_sample, created_at AS date
                 FROM reviews WHERE id = ?'
            );
            $row->execute([$id]);
            $review = $row->fetch();
            $review['rating']  = (int)$review['rating'];
            $review['helpful'] = (int)$review['helpful'];
            $review['sample']  = (bool)$review['is_sample'];
            unset($review['is_sample']);

            respond(['ok' => true, 'review' => $review], 201);
        }

        // ---------- HELPFUL: one vote per visitor ----------
        case 'helpful': {
            $tid = token();
            $id  = $body['id'] ?? '';
            $chk = db()->prepare('SELECT 1 FROM reviews WHERE id = ?');
            $chk->execute([$id]);
            if (!$chk->fetchColumn()) fail('Review not found', 404);

            $ins = db()->prepare(
                'INSERT IGNORE INTO review_helpful_votes (review_id, voter_token) VALUES (?, ?)'
            );
            $ins->execute([$id, $tid]);

            if ($ins->rowCount() > 0) {
                db()->prepare('UPDATE reviews SET helpful = helpful + 1 WHERE id = ?')->execute([$id]);
            }
            $n = db()->prepare('SELECT helpful FROM reviews WHERE id = ?');
            $n->execute([$id]);
            respond(['ok' => true, 'helpful' => (int)$n->fetchColumn(), 'voted' => $ins->rowCount() > 0]);
        }

        // ---------- FAVOURITES: toggle save ----------
        case 'toggleSave': {
            $tid = token();
            $id  = $body['id'] ?? '';
            $chk = db()->prepare('SELECT 1 FROM reviews WHERE id = ?');
            $chk->execute([$id]);
            if (!$chk->fetchColumn()) fail('Review not found', 404);

            $find = db()->prepare('SELECT 1 FROM review_favourites WHERE review_id = ? AND visitor_token = ?');
            $find->execute([$id, $tid]);
            if ($find->fetchColumn()) {
                db()->prepare('DELETE FROM review_favourites WHERE review_id = ? AND visitor_token = ?')
                   ->execute([$id, $tid]);
                respond(['ok' => true, 'saved' => false]);
            } else {
                db()->prepare('INSERT INTO review_favourites (review_id, visitor_token) VALUES (?, ?)')
                   ->execute([$id, $tid]);
                respond(['ok' => true, 'saved' => true]);
            }
        }

        // ---------- FAVOURITES: list this visitor's saved ids ----------
        case 'myFavourites': {
            $tid = token();
            $rows = db()->prepare('SELECT review_id FROM review_favourites WHERE visitor_token = ?');
            $rows->execute([$tid]);
            respond(['ok' => true, 'saved' => array_column($rows->fetchAll(), 'review_id')]);
        }

        // ---------- ADMIN: export emails for follow-up ----------
        // Call with ?action=export&key=YOUR_EXPORT_SECRET
        case 'export': {
            if (($_GET['key'] ?? '') !== EXPORT_SECRET) fail('Forbidden', 403);

            $rows = db()->query(
                'SELECT id, name, email, product, title, rating, created_at
                 FROM reviews
                 WHERE email <> ""
                 ORDER BY created_at DESC'
            )->fetchAll();
            foreach ($rows as &$r) $r['rating'] = (int)$r['rating'];
            respond(['ok' => true, 'count' => count($rows), 'rows' => $rows]);
        }

        // ---------- HEALTH CHECK (debugging aid) ----------
        case 'health': {
            $out = ['ok' => true];
            try {
                $out['db_connect'] = 'ok';
                $out['tables'] = [];
                $stmt = db()->query('SHOW TABLES');
                foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $t) $out['tables'][] = $t;

                foreach (['reviews','review_helpful_votes','review_favourites'] as $t) {
                    $c = db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
                    $out['count_'.$t] = (int)$c;
                }

                $out['has_email_column'] = false;
                $cols = db()->query('SHOW COLUMNS FROM reviews')->fetchAll();
                foreach ($cols as $c) if ($c['Field'] === 'email') $out['has_email_column'] = true;
            } catch (Throwable $e) {
                $out['ok'] = false;
                $out['error'] = $e->getMessage();
            }
            respond($out);
        }

        // ---------- One-time seed of the starter reviews ----------
        case 'seed': {
            $count = (int)db()->query('SELECT COUNT(*) FROM reviews')->fetchColumn();
            if ($count > 0) fail('Database already has reviews; refusing to seed', 409);

            $seed = [
                ['s1','Maya Chen','maya@example.com','AeroPress coffee maker','Food & Lifestyle',5,'A brilliant coffee companion','Makes the smoothest coffee I have ever had at home. Easy to clean and worth every penny.',18],
                ['s2','David Okafor','david@example.com','SonicPro wireless earbuds','Technology',2,'Sound is fine, durability is not','The left earbud started crackling after two weeks. I expected better build quality.',7],
                ['s3','Elena Rossi','elena@example.com','Lumina desk lamp','Home & Living',5,'Beautiful and practical','Adjustable warmth and brightness. The design is minimal and elegant. Totally recommend.',14],
                ['s4','James Park','james@example.com','TrailMaster hiking boots','Fashion & Outdoors',4,'Comfortable from day one','Comfortable right out of the box. Went on a long hike with no blisters. Great purchase.',11],
                ['s5','Zara Ali','zara@example.com','BrewMaster kettle','Home & Living',1,'Stopped working too soon','Stopped heating after three weeks. Customer service was helpful but quality control needs work.',9],
                ['s6','Tom Becker','tom@example.com','FlexGrip phone stand','Technology',3,'Useful, but could be sturdier','Does the job, but the hinge is loose. For the price it is fine, but I expected more.',5],
                ['s7','Nina Voss','nina@example.com','PureAir purifier','Home & Living',5,'A noticeable difference','Quiet operation, sleek look and a useful filter. It has been a great purchase for our home.',21],
                ['s8','Carlos Mendez','carlos@example.com','VoltEdge power bank','Technology',2,'Runs warm and charges slowly','Charges slowly and gets quite warm. It works, but I expected faster charging for the price.',4],
                ['s9','Priya Nair','priya@example.com','SnackBox lunch container','Food & Lifestyle',5,'Simple and genuinely useful','Leak-proof, easy to clean and perfect for portion control. Love it!',13],
            ];
            $stmt = db()->prepare(
                'INSERT INTO reviews (id, name, email, product, category, rating, title, text, helpful, is_sample)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
            );
            foreach ($seed as $s) $stmt->execute($s);
            respond(['ok' => true, 'seeded' => count($seed)]);
        }

        default:
            fail('Unknown action', 404);
    }
} catch (Throwable $e) {
    error_log('HelloReviews API error: ' . $e->getMessage());
    respond([
        'ok'    => false,
        'error' => 'Server error',
        'detail'=> $e->getMessage(),
    ], 500);
}