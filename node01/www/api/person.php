<?php
//กำหนดค่า Access-Control-Allow-Origin ให้ เครื่อง อื่น ๆ สามารถเรียกใช้งานหน้านี้ได้
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

//ตั้งค่าการเชื่อมต่อฐานข้อมูล
require_once('../conn.php');

$method = $_SERVER['REQUEST_METHOD'];

//ตรวจสอบหากใช้ Method GET  // เมธอด
if ($method == 'GET') {
	//ตรวจสอบการส่งค่า id
	if (isset($_GET['id']) && !empty($_GET['id'])) {

		$id = $_GET['id'];

		//คำสั่ง SQL กรณี มีการส่งค่า id มาให้แสดงเฉพาะข้อมูลของ id นั้น
		$stmt = $dbh->prepare("SELECT * FROM tbperson, tbprefix WHERE tbperson.pre_toid=tbprefix.preid AND  tbperson.id =:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
	} else {
		//คำสั่ง SQL แสดงข้อมูลทั้งหมด
		$stmt = $dbh->prepare("SELECT * FROM tbperson, tbprefix WHERE tbperson.pre_toid=tbprefix.preid");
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
		$pre_toid = $res['pre_toid'];
		$fname = $res['fname'];
		$lname = $res['lname'];

		//คำสั่ง SQL สำหรับเพิ่มข้อมูลใน Database
		$stmt = $dbh->prepare("INSERT INTO tbperson (id, pre_toid, fname, lname) VALUES (NULL,:pre_toid, :fname,:lname)");
		$stmt->bindParam(':pre_toid', $pre_toid);
		$stmt->bindParam(':fname', $fname);
		$stmt->bindParam(':lname', $lname);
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

		$pre_toid = $res['pre_toid'];
		$fname = $res['fname'];
		$lname = $res['lname'];

		$stmt = $dbh->prepare("UPDATE tbperson SET pre_toid =:pre_toid, fname =:fname, lname =:lname WHERE id =:id");
		$stmt->bindParam(':pre_toid', $pre_toid);
		$stmt->bindParam(':fname', $fname);
		$stmt->bindParam(':lname', $lname);
		$stmt->bindParam(':id', $id);
		$res = $stmt->execute();

		if ($res) {
			echo json_encode(['status' => 'ok', 'message' => 'Update Data Complete']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Error']);
		}
	}
}
//ตรวจสอบการเรียกใช้งานว่าเป็น Method DELETE หรือไม่
if ($method == 'DELETE') {

	if (isset($_GET['id']) && !empty($_GET['id'])) {
		// การลบข้อมูล (Delete)

		$id = $_GET['id'];

		$stmt = $dbh->prepare("DELETE FROM tbperson WHERE id =:id");
		$stmt->bindParam(':id', $id);
		$res = $stmt->execute();

		if ($res) {
			echo json_encode(['status' => 'ok', 'message' => 'Delete Data Complete']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Error']);
		}
	}
}
