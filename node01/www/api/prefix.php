<?php
//กำหนดค่า Access-Control-Allow-Origin ให้ เครื่อง อื่น ๆ สามารถเรียกใช้งานหน้านี้ได้
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

//ตั้งค่าการเชื่อมต่อฐานข้อมูล
require_once('../conn.php');

$method = $_SERVER["REQUEST_METHOD"];

//ตรวจสอบหากใช้ Method GET
if ($method == 'GET') {
	//ตรวจสอบการส่งค่า id
	if (isset($_GET['id']) && !empty($_GET['id'])) {

		$id = $_GET['id'];

		$stmt = $dbh->prepare("SELECT * FROM tbprefix WHERE preid =:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
	} else {
		//คำสั่ง SQL แสดงข้อมูลทั้งหมด
		$stmt = $dbh->prepare("SELECT * FROM tbprefix");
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
		// $preid = $res['preid'];
		$prename = $res['prename'];

		//คำสั่ง SQL สำหรับเพิ่มข้อมูลใน Database
		$stmt = $dbh->prepare("INSERT INTO tbprefix (preid, prename) VALUES (NULL,:prename)");
		$stmt->bindParam(':prename', $prename);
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
		$prename = $res['prename'];

		//คำสั่ง SQL สำหรับแก้ไขข้อมูลใน Database โดยจะแก้ไขเฉพาะข้อมูลตามค่า id ที่ส่งมา
		$stmt = $dbh->prepare("UPDATE tbprefix SET prename =:prename WHERE preid =:id");
		$stmt->bindParam(':prename', $prename);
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

	//ตรวจสอบว่ามีการส่งค่า id มาหรือไม่
	if (isset($_GET['id']) && !empty($_GET['id'])) {

		$id = $_GET['id'];

		//คำสั่ง SQL สำหรับลบข้อมูลใน Database ตามค่า id ที่ส่งมา
		$stmt = $dbh->prepare("DELETE FROM tbprefix WHERE preid =:id");
		$stmt->bindParam(':id', $id);
		$res = $stmt->execute();

		if ($res) {
			echo json_encode(['status' => 'ok', 'message' => 'Delete Data Complete']);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Error']);
		}
	}
}
