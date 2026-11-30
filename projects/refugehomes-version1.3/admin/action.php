<?php
require __DIR__ . '/../includes/admin.php';
require_login();
check_csrf();

$list = valid_list((string) ($_POST['list'] ?? ''));
$id = (string) ($_POST['id'] ?? '');
$do = (string) ($_POST['do'] ?? '');

$items = load_json($list, []);
$i = find_index($items, $id);
if ($i === null) {
    flash('That item no longer exists.', 'error');
    header('Location: index.php?list=' . $list);
    exit;
}

$title = $items[$i]['title'] ?? 'Item';
$removed = [];
$redirect = 'index.php?list=' . $list;

switch ($do) {
    case 'up':
    case 'down':
        $j = $do === 'up' ? $i - 1 : $i + 1;
        if (isset($items[$j])) {
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }
        break;
    case 'publish':
        $items[$i]['published'] = empty($items[$i]['published']);
        flash($title . ($items[$i]['published'] ? ' is now visible on the site.' : ' is now hidden from the site.'));
        break;
    case 'duplicate':
        // A copy placed straight after the original, hidden until it is checked and published.
        // Photos are shared: a photo is only deleted once no listing uses it any more.
        $copy = $items[$i];
        $copy['id'] = make_id($title);
        $copy['title'] = mb_substr($title . ' (copy)', 0, 140);
        $copy['published'] = false;
        array_splice($items, $i + 1, 0, [$copy]);
        $redirect = 'edit.php?list=' . $list . '&id=' . urlencode($copy['id']);
        flash('Copy created. It is hidden from the website: change the title and details, then tick “Show on the website” and save.');
        break;
    case 'room':
        $items[$i]['rooms'] = hmo_rooms($items[$i]);
        $k = (int) ($_POST['room'] ?? -1);
        if (!is_hmo($items[$i]) || !isset($items[$i]['rooms'][$k])) {
            flash('That room no longer exists.', 'error');
            break;
        }
        $room = &$items[$i]['rooms'][$k];
        $room['status'] = $room['status'] === 'let' ? 'available' : 'let';
        flash($room['name'] . ' at ' . $title . ' marked as ' . ($room['status'] === 'let' ? 'let.' : 'vacant.'));
        unset($room);
        $items[$i] = hmo_sync($items[$i]);
        break;
    case 'status':
        if (is_hmo($items[$i])) {
            flash('This is a house share: mark individual rooms as let or vacant instead.', 'error');
            break;
        }
        $items[$i]['status'] = ($items[$i]['status'] ?? '') === 'let' ? 'available' : 'let';
        flash($title . ' marked as ' . ($items[$i]['status'] === 'let' ? 'let agreed.' : 'available.'));
        break;
    case 'delete':
        foreach (['images', 'before', 'after'] as $k) $removed = array_merge($removed, $items[$i][$k] ?? []);
        array_splice($items, $i, 1);
        flash($title . ' deleted.');
        break;
    default:
        http_response_code(400);
        exit('Unknown action');
}

if (!save_json($list, array_values($items))) {
    flash('Could not save. Check that the /data folder is writable.', 'error');
} elseif ($removed) {
    remove_unused($removed);
}

header('Location: ' . $redirect);
