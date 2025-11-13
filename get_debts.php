<?php
$conn = new mysqli("localhost", "root", "", "mojeeb_db");
if ($conn->connect_error) die("اتصال ناکام شد: " . $conn->connect_error);

$customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;
$selected_debt = isset($_GET['edit_debt']) ? intval($_GET['edit_debt']) : 0;

$options = '<option value="">انتخاب بدهی</option>';

if($customer_id > 0){
    $debts = $conn->query("SELECT * FROM customer_debts WHERE customer_id=$customer_id ORDER BY debt_id DESC");
    while($d = $debts->fetch_assoc()){
        $sel = ($d['debt_id'] == $selected_debt) ? 'selected' : '';
        $options .= '<option value="'.$d['debt_id'].'" '.$sel.'>'.$d['total_debt'].' (مانده: '.$d['remaining_afg'].' AFG / '.$d['remaining_usd'].' USD)</option>';
    }
}
echo $options;
?>
