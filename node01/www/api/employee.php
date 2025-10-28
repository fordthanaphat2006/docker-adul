<?php
//กำหนดค่า Access-Control-Allow-Origin ให้ เครื่อง อื่น ๆ สามารถเรียกใช้งานหน้านี้ได้
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once('../conn.php');

$method = $_SERVER["REQUEST_METHOD"];

//ตรวจสอบหากใช้ Method GET
if ($method == 'GET') {

	if (isset($_GET['id']) && !empty($_GET['id'])) {

		$id = $_GET['id'];

		$stmt = $dbh->prepare("SELECT * FROM tbemployees, tbprefix WHERE tbemployees.pre_toid = tbprefix.preid AND tbemployees.id =:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
	} else {
		$stmt = $dbh->prepare("SELECT * FROM tbemployees, tbprefix WHERE tbemployees.pre_toid = tbprefix.preid");
		$stmt->execute();
	}
	$res = $stmt->fetchAll(PDO::FETCH_ASSOC);

	//สร้างตัวแปร array สำหรับเก็บข้อมูลที่ได้
	$data = [];
	foreach ($res as $row) {
		$data[] = $row;
	}
	echo json_encode(["data" => $data]);
}
// POST
//อ่านข้อมูลที่ส่งมาแล้วเก็บไว้ที่ตัวแปร data
$data = file_get_contents("php://input");

//แปลงข้อมูลที่อ่านได้ เป็น array แล้วเก็บไว้ที่ตัวแปร result
$res = json_decode($data, true);

//ตรวจสอบการเรียกใช้งานว่าเป็น Method POST หรือไม่
if ($method == 'POST') {

	if (!empty($res)) {
		$pretoid = $res['pre_toid'];
		$firstName = $res['first_name'];
		$lastName = $res['last_name'];
		$emailAddress = $res['email_address'];

		//คำสั่ง SQL สำหรับเพิ่มข้อมูลใน Database
		$stmt = $dbh->prepare("INSERT INTO tbemployees (id, pre_toid, first_name,last_name,email_address) VALUES (NULL, :pretoid,:firstName,:lastName,:emailAddress)");
		$stmt->bindParam(':pretoid', $pretoid);
		$stmt->bindParam(':firstName', $firstName);
		$stmt->bindParam(':lastName', $lastName);
		$stmt->bindParam(':emailAddress', $emailAddress);
		$res = $stmt->execute();
		if ($res) {
			echo json_encode(['status' => 'ok', 'message' => 'Insert Data Complete']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Error']);
		}
	}
}
// putt
//ตรวจสอบการเรียกใช้งานว่าเป็น Method PUT หรือไม่
if ($method == 'PUT') {
	if (isset($_GET['id']) && !empty($_GET['id'])) {
		$id = $_GET['id'];
		$pretoid = $res['pre_toid'];
		$firstName = $res['first_name'];
		$lastName = $res['last_name'];
		$emailAddress = $res['email_address'];

		$stmt = $dbh->prepare("UPDATE tbemployees SET pre_toid =:pretoid, first_name =:firstName, last_name =:lastName, email_address =:emailAddress WHERE id =:id");
		$stmt->bindParam(':pretoid', $pretoid);
		$stmt->bindParam(':firstName', $firstName);
		$stmt->bindParam(':lastName', $lastName);
		$stmt->bindParam(':emailAddress', $emailAddress);
		$stmt->bindParam(':id', $id);

		$res = $stmt->execute();

		if ($res) {
			echo json_encode(['status' => 'ok', 'message' => 'Update Data Complete']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Error']);
		}
	}
}
//  delete
//ตรวจสอบการเรียกใช้งานว่าเป็น Method DELETE หรือไม่
if ($method == 'DELETE') {

	if (isset($_GET['id']) && !empty($_GET['id'])) {

		$id = $_GET['id'];

		$stmt = $dbh->prepare("DELETE FROM tbemployees WHERE id =:id");
		$stmt->bindParam(':id', $id);
		$res = $stmt->execute();
		if ($res) {
			echo json_encode(['status' => 'ok', 'message' => 'Delete Data Complete']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Error']);
		}
	}
}
