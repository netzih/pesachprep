<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

define('PASSWORD', 'pesach86');
define('DATA_FILE', __DIR__ . '/data.json');

function getDefaultData() {
    return [
        'inventory' => [
            ['id' => '1', 'name' => 'Fruits and Vegetables', 'status' => 'need', 'qtyMissing' => 0, 'order' => 0],
            ['id' => '2', 'name' => 'Kosher Salt', 'status' => 'need', 'qtyMissing' => 0, 'order' => 1],
            ['id' => '3', 'name' => 'Chicken Necks', 'status' => 'need', 'qtyMissing' => 0, 'order' => 2],
            ['id' => '4', 'name' => 'Marror', 'status' => 'need', 'qtyMissing' => 0, 'order' => 3],
            ['id' => '5', 'name' => 'Nuts', 'status' => 'need', 'qtyMissing' => 0, 'order' => 4],
            ['id' => '6', 'name' => 'Salt', 'status' => 'need', 'qtyMissing' => 0, 'order' => 5],
            ['id' => '7', 'name' => 'Plastic Cutlery', 'status' => 'need', 'qtyMissing' => 0, 'order' => 6],
            ['id' => '8', 'name' => '9x13 Inch Pans', 'status' => 'need', 'qtyMissing' => 0, 'order' => 7],
            ['id' => '9', 'name' => 'Potatoes (80 LBS)', 'status' => 'need', 'qtyMissing' => 0, 'order' => 8],
            ['id' => '10', 'name' => 'Onions (20)', 'status' => 'need', 'qtyMissing' => 0, 'order' => 9],
            ['id' => '11', 'name' => 'Eggs (80)', 'status' => 'need', 'qtyMissing' => 0, 'order' => 10],
            ['id' => '12', 'name' => 'Carrots', 'status' => 'need', 'qtyMissing' => 0, 'order' => 11],
            ['id' => '13', 'name' => 'Beets', 'status' => 'need', 'qtyMissing' => 0, 'order' => 12],
            ['id' => '14', 'name' => 'Apples', 'status' => 'need', 'qtyMissing' => 0, 'order' => 13],
            ['id' => '15', 'name' => 'Pears', 'status' => 'need', 'qtyMissing' => 0, 'order' => 14],
            ['id' => '16', 'name' => 'Lettuce', 'status' => 'need', 'qtyMissing' => 0, 'order' => 15],
            ['id' => '17', 'name' => 'Oranges (for juice)', 'status' => 'need', 'qtyMissing' => 0, 'order' => 16],
            ['id' => '18', 'name' => 'Lemons (for juice)', 'status' => 'need', 'qtyMissing' => 0, 'order' => 17],
            ['id' => '19', 'name' => 'Paper Towels', 'status' => 'need', 'qtyMissing' => 0, 'order' => 18],
        ],
        'jobs' => [
            ['id' => '1', 'title' => 'Check inventory for plastic cutlery', 'deadline' => '2026-03-29', 'deadlineLabel' => 'Sunday Mar 29', 'assignee' => '', 'done' => false, 'order' => 0],
            ['id' => '2', 'title' => 'Kasher 9x13 Inch pans (find out from Mommy how many)', 'deadline' => '2026-03-29', 'deadlineLabel' => 'Sunday Mar 29', 'assignee' => '', 'done' => false, 'order' => 1],
            ['id' => '3', 'title' => 'Kashering and lining upstairs', 'deadline' => '2026-03-29', 'deadlineLabel' => 'Sunday Mar 29', 'assignee' => '', 'done' => false, 'order' => 2],
            ['id' => '4', 'title' => 'Haircuts', 'deadline' => '2026-03-29', 'deadlineLabel' => 'Sunday Mar 29', 'assignee' => '', 'done' => false, 'order' => 3],
            ['id' => '5', 'title' => 'Peel Carrots and Beets, put into the fridge', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 4],
            ['id' => '6', 'title' => 'Crack Nuts', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 5],
            ['id' => '7', 'title' => 'Peel Apples', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 6],
            ['id' => '8', 'title' => 'Peel Pears', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 7],
            ['id' => '9', 'title' => 'Checking Lettuce', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 8],
            ['id' => '10', 'title' => 'Orange Juice', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 9],
            ['id' => '11', 'title' => 'Lemon Juice', 'deadline' => '2026-03-30', 'deadlineLabel' => 'Monday Mar 30', 'assignee' => '', 'done' => false, 'order' => 10],
            ['id' => '12', 'title' => 'Peel Potatoes, Onions and grate and put into trays for Kugel, Par Bake 20 Kugels (80LBS potatoes, 20 Onions, 80 eggs, salt)', 'deadline' => '2026-03-31', 'deadlineLabel' => 'Tuesday Mar 31', 'assignee' => '', 'done' => false, 'order' => 11],
            ['id' => '13', 'title' => 'Checking more Lettuce', 'deadline' => '2026-03-31', 'deadlineLabel' => 'Tuesday Mar 31', 'assignee' => '', 'done' => false, 'order' => 12],
            ['id' => '14', 'title' => 'Soup', 'deadline' => '2026-03-31', 'deadlineLabel' => 'Tuesday Mar 31', 'assignee' => '', 'done' => false, 'order' => 13],
            ['id' => '15', 'title' => 'Cut Paper Towel', 'deadline' => '2026-03-31', 'deadlineLabel' => 'Tuesday Mar 31', 'assignee' => '', 'done' => false, 'order' => 14],
            ['id' => '16', 'title' => 'Bedikas Chametz', 'deadline' => '2026-04-01', 'deadlineLabel' => 'Wednesday Apr 1 (Erev Pesach)', 'assignee' => '', 'done' => false, 'order' => 15],
            ['id' => '17', 'title' => 'Prepare Maror', 'deadline' => '2026-04-01', 'deadlineLabel' => 'Wednesday Apr 1 (Erev Pesach)', 'assignee' => '', 'done' => false, 'order' => 16],
            ['id' => '18', 'title' => 'Prepare Zeroa', 'deadline' => '2026-04-01', 'deadlineLabel' => 'Wednesday Apr 1 (Erev Pesach)', 'assignee' => '', 'done' => false, 'order' => 17],
            ['id' => '19', 'title' => 'Charoset', 'deadline' => '2026-04-01', 'deadlineLabel' => 'Wednesday Apr 1 (Erev Pesach)', 'assignee' => '', 'done' => false, 'order' => 18],
            ['id' => '20', 'title' => 'Salt Water', 'deadline' => '2026-04-01', 'deadlineLabel' => 'Wednesday Apr 1 (Erev Pesach)', 'assignee' => '', 'done' => false, 'order' => 19],
        ],
        'people' => [],
    ];
}

function loadData() {
    if (!file_exists(DATA_FILE)) {
        $data = getDefaultData();
        saveData($data);
        return $data;
    }
    $fp = fopen(DATA_FILE, 'r');
    flock($fp, LOCK_SH);
    $content = file_get_contents(DATA_FILE);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode($content, true) ?: getDefaultData();

    // Migration: ensure people array exists
    if (!isset($data['people'])) {
        $data['people'] = [];
        foreach ($data['jobs'] as $job) {
            if (!empty($job['assignee']) && !in_array($job['assignee'], $data['people'])) {
                $data['people'][] = $job['assignee'];
            }
        }
        saveData($data);
    }

    return $data;
}

function saveData($data) {
    $fp = fopen(DATA_FILE, 'c');
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
    flock($fp, LOCK_UN);
    fclose($fp);
}

function checkAuth($input) {
    $password = $input['password'] ?? '';
    if ($password !== PASSWORD) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid password']);
        exit;
    }
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'load') {
        $password = $_GET['password'] ?? '';
        if ($password !== PASSWORD) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid password']);
            exit;
        }
        echo json_encode(loadData());
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    checkAuth($input);

    switch ($action) {
        case 'update_item':
            $data = loadData();
            $id = $input['id'] ?? '';
            foreach ($data['inventory'] as &$item) {
                if ($item['id'] === $id) {
                    if (isset($input['status'])) $item['status'] = $input['status'];
                    if (isset($input['qtyMissing'])) $item['qtyMissing'] = (int)$input['qtyMissing'];
                    if (isset($input['name'])) $item['name'] = $input['name'];
                    break;
                }
            }
            saveData($data);
            echo json_encode(['success' => true]);
            break;

        case 'update_job':
            $data = loadData();
            $id = $input['id'] ?? '';
            foreach ($data['jobs'] as &$job) {
                if ($job['id'] === $id) {
                    if (isset($input['done'])) $job['done'] = (bool)$input['done'];
                    if (isset($input['assignee'])) $job['assignee'] = $input['assignee'];
                    if (isset($input['title'])) $job['title'] = $input['title'];
                    if (isset($input['deadline'])) $job['deadline'] = $input['deadline'];
                    if (isset($input['deadlineLabel'])) $job['deadlineLabel'] = $input['deadlineLabel'];
                    break;
                }
            }
            saveData($data);
            echo json_encode(['success' => true]);
            break;

        case 'add_item':
            $data = loadData();
            $maxId = 0;
            foreach ($data['inventory'] as $item) {
                if ((int)$item['id'] > $maxId) $maxId = (int)$item['id'];
            }
            $newItem = [
                'id' => (string)($maxId + 1),
                'name' => $input['name'] ?? 'New Item',
                'status' => 'need',
                'qtyMissing' => (int)($input['qtyMissing'] ?? 0),
                'order' => count($data['inventory']),
            ];
            $data['inventory'][] = $newItem;
            saveData($data);
            echo json_encode(['success' => true, 'item' => $newItem]);
            break;

        case 'add_job':
            $data = loadData();
            $maxId = 0;
            foreach ($data['jobs'] as $job) {
                if ((int)$job['id'] > $maxId) $maxId = (int)$job['id'];
            }
            $newJob = [
                'id' => (string)($maxId + 1),
                'title' => $input['title'] ?? 'New Job',
                'deadline' => $input['deadline'] ?? '',
                'deadlineLabel' => $input['deadlineLabel'] ?? '',
                'assignee' => $input['assignee'] ?? '',
                'done' => false,
                'order' => count($data['jobs']),
            ];
            $data['jobs'][] = $newJob;
            saveData($data);
            echo json_encode(['success' => true, 'job' => $newJob]);
            break;

        case 'delete_item':
            $data = loadData();
            $id = $input['id'] ?? '';
            $data['inventory'] = array_values(array_filter($data['inventory'], fn($item) => $item['id'] !== $id));
            saveData($data);
            echo json_encode(['success' => true]);
            break;

        case 'delete_job':
            $data = loadData();
            $id = $input['id'] ?? '';
            $data['jobs'] = array_values(array_filter($data['jobs'], fn($job) => $job['id'] !== $id));
            saveData($data);
            echo json_encode(['success' => true]);
            break;

        case 'add_person':
            $data = loadData();
            $name = trim($input['name'] ?? '');
            if ($name === '') {
                http_response_code(400);
                echo json_encode(['error' => 'Name is required']);
                break;
            }
            // Case-insensitive duplicate check
            $exists = false;
            foreach ($data['people'] as $p) {
                if (strcasecmp($p, $name) === 0) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $data['people'][] = $name;
                saveData($data);
            }
            echo json_encode(['success' => true, 'people' => $data['people']]);
            break;

        case 'reset':
            saveData(getDefaultData());
            echo json_encode(['success' => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Unknown action']);
            break;
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
