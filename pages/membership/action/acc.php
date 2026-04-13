<?php
use SLiMS\DB;
use SLiMS\Plugins;

defined('INDEX_AUTH') or die('Direct access is not allowed!');

// Whitelist: kolom dari tabel pendaftaran yang boleh masuk ke tabel member
const MEMBER_COLUMN_WHITELIST = [
    'member_id', 'member_name', 'gender', 'birth_date', 'member_type_id',
    'member_address', 'member_mail_address', 'member_email', 'postal_code',
    'inst_name', 'member_image', 'pin', 'member_phone', 'member_fax',
    'member_notes', 'mpasswd',
];

$member_id = $_POST['form']['member_id'] ?? 0;
Plugins::getInstance()->execute('member_self_before_acc', ['member_id' => $member_id, 'activeSchema' => $activeSchema]);

$schema = $activeSchema->fetchObject();
$baseTable = 'self_registration_' . trim(strtolower(str_replace(' ', '_', $schema->name)));

try {
    $data = DB::getInstance()->prepare('SELECT * FROM ' . $baseTable . ' WHERE member_id = ?');
    $data->execute([$member_id]);

    if ($data->rowCount() < 1) {
        redirect()->back();
        exit;
    }

    $result = $data->fetch(PDO::FETCH_ASSOC);
    $result_customs = [];

    // Check if member_id already exists in active member table
    $checkMember = DB::getInstance()->prepare('SELECT member_id FROM member WHERE member_id = ?');
    $checkMember->execute([$member_id]);
    if ($checkMember->rowCount() > 0) {
        toastr('NIS/ID ' . htmlspecialchars($member_id) . ' sudah terdaftar sebagai anggota aktif.')->error();
        exit;
    }

    $columnNames = array_keys($result);
    foreach ($columnNames as $columnName) {
        $newValue = $_POST['form'][$columnName] ?? '';

        if (is_array($newValue)) $newValue = json_encode($newValue);

        // Handle custom advance fields
        if (substr($columnName, 0, 4) === 'adv_') {
            if (!isset($result_customs['member_id'])) {
                $result_customs['member_id'] = $member_id;
            }
            $result_customs[$columnName] = $newValue;
            unset($result[$columnName]);
            continue;
        }

        // Skip non-whitelisted columns — do not let them into member table
        if (!in_array($columnName, MEMBER_COLUMN_WHITELIST)) {
            unset($result[$columnName]);
            continue;
        }

        // Hash password properly
        if ($columnName === 'mpasswd' && !empty($newValue)) {
            $newValue = password_hash($newValue, PASSWORD_BCRYPT);
        }

        if (empty($newValue)) continue;

        $result[$columnName] = $newValue;
    }

    // Set required member fields
    $result['input_date']        = date('Y-m-d');
    $result['register_date']     = date('Y-m-d');
    $result['member_since_date'] = date('Y-m-d');
    $result['last_update']       = date('Y-m-d');
    $result['expire_date']       = date('Y-m-d', strtotime('+1 year'));
    $result['is_new']            = 1;

    // Use member_type expire_date if available
    if (!empty($result['member_type_id'])) {
        $memberType = DB::getInstance()->prepare('SELECT member_periode FROM mst_member_type WHERE member_type_id = ?');
        $memberType->execute([$result['member_type_id']]);
        if ($memberType->rowCount() === 1) {
            $periode = $memberType->fetchObject()->member_periode;
            $result['expire_date'] = date('Y-m-d', strtotime('+' . (int)$periode . ' days'));
        }
    }

    $columns = implode(',', array_map(fn($col) => '`' . $col . '` = ?', array_keys($result)));

    $insert = DB::getInstance()->prepare('INSERT INTO `member` SET ' . $columns);
    $process = $insert->execute(array_values($result));

    if (!$process) {
        throw new \Exception('Gagal menyimpan data anggota ke database.');
    }

    // Handle custom fields
    if (count($result_customs) > 0) {
        $column_customs = implode(',', array_map(fn($col) => '`' . $col . '` = ?', array_keys($result_customs)));
        $insert_custom = DB::getInstance()->prepare('INSERT IGNORE INTO `member_custom` SET ' . $column_customs);
        $insert_custom->execute(array_values($result_customs));
    }

    Plugins::getInstance()->execute('member_self_after_acc', ['member_id' => $member_id]);

    toastr('Data berhasil disimpan')->success();

    // Delete from pending table
    $delete = DB::getInstance()->prepare('DELETE FROM ' . $baseTable . ' WHERE member_id = ?');
    $delete->execute([$member_id]);

    echo '<script>top.jQuery.colorbox.close();</script>';
    redirect()->simbioAJAX(pluginUrl(reset: true));

} catch (\Exception $e) {
    toastr($e->getMessage())->error();
}
exit;
