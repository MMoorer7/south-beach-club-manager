<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function respond($value, int $status=200): void { http_response_code($status); echo json_encode($value); exit; }
function invalid(string $message): void { throw new InvalidArgumentException($message); }
if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET','POST','PUT','DELETE'], true)) respond(['error'=>'Method not allowed'],405);
if ($method !== 'GET' && !hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) respond(['error'=>'Refresh the page and try again.'],403);
$entity = $_GET['entity'] ?? 'dashboard';
$fields = [
 'employees'=>['name','role_id','phone','hourly_rate','active'],
 'sections'=>['name','capacity','price'], 'customers'=>['name','phone','email'],
 'bottles'=>['name','category','price'],
 'reservations'=>['customer_id','section_id','employee_id','event_date','guests','status','section_price','notes'],
 'reservation_bottles'=>['reservation_id','bottle_id','quantity','unit_price']
];
if (!isset($fields[$entity]) && !in_array($entity,['dashboard','roles'],true)) respond(['error'=>'Unknown resource'],404);
try {
 $path = dirname(__DIR__).'/config.php';
 if (!is_file($path)) respond(['error'=>'Setup needed: copy 05_COPY_THIS_FILE_TO_config.php to config.php and enter your MySQL settings.'],503);
 $config = require $path;
 $db = new PDO('mysql:host='.$config['host'].';port='.$config['port'].';dbname='.$config['database'].';charset=utf8mb4',$config['username'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 if ($method === 'GET') {
  $sql = [
   'employees'=>'SELECT e.*, r.name AS role_name FROM employees e JOIN roles r ON r.id=e.role_id ORDER BY e.id DESC',
   'customers'=>'SELECT * FROM customers ORDER BY id DESC', 'sections'=>'SELECT * FROM sections ORDER BY id',
   'bottles'=>'SELECT * FROM bottles ORDER BY name', 'roles'=>'SELECT * FROM roles ORDER BY id',
   'reservations'=>"SELECT r.*, c.name AS customer_name,s.name AS section_name,e.name AS employee_name, r.section_price+COALESCE((SELECT SUM(rb.quantity*rb.unit_price) FROM reservation_bottles rb WHERE rb.reservation_id=r.id),0) AS total FROM reservations r JOIN customers c ON c.id=r.customer_id JOIN sections s ON s.id=r.section_id LEFT JOIN employees e ON e.id=r.employee_id ORDER BY r.event_date DESC,r.id DESC",
   'reservation_bottles'=>'SELECT rb.*, b.name AS bottle_name,c.name AS customer_name,r.event_date,rb.quantity*rb.unit_price AS subtotal FROM reservation_bottles rb JOIN bottles b ON b.id=rb.bottle_id JOIN reservations r ON r.id=rb.reservation_id JOIN customers c ON c.id=r.customer_id ORDER BY rb.id DESC'
  ];
  if ($entity === 'dashboard') {
   $data=$db->query("SELECT (SELECT COUNT(*) FROM reservations WHERE event_date=CURRENT_DATE AND status<>'Cancelled') AS tonight,(SELECT COUNT(*) FROM employees WHERE active=1) AS staff,(SELECT COUNT(*) FROM sections) AS sections,(SELECT COUNT(*) FROM bottles) AS bottles, COALESCE((SELECT SUM(r.section_price+COALESCE((SELECT SUM(rb.quantity*rb.unit_price) FROM reservation_bottles rb WHERE rb.reservation_id=r.id),0)) FROM reservations r WHERE r.event_date=CURRENT_DATE AND r.status<>'Cancelled'),0) AS booked_value, CURRENT_DATE AS today")->fetch();
  } else $data=$db->query($sql[$entity])->fetchAll();
  respond(['data'=>$data,'csrf'=>$_SESSION['csrf']]);
 }
 if (!isset($fields[$entity])) respond(['error'=>'This resource is read only'],405);
 $id=filter_var($_GET['id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 if (in_array($method,['PUT','DELETE'],true) && !$id) invalid('A valid record ID is required.');
 $db->beginTransaction();
 if ($method==='DELETE') {
  $stmt=$db->prepare("DELETE FROM $entity WHERE id=?"); $stmt->execute([$id]);
  if (!$stmt->rowCount()) { $db->rollBack(); respond(['error'=>'Record not found'],404); }
  $db->commit(); respond(['message'=>'Record deleted']);
 }
 $raw=file_get_contents('php://input');
 if (strlen($raw)>20000) invalid('Request too large.');
 $input=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
 if (!is_array($input)) invalid('A JSON object is required.');
 $data=[];
 foreach ($fields[$entity] as $key) {
  if (!array_key_exists($key,$input)) invalid('Missing field: '.$key);
  $value=$input[$key];
  if (is_array($value)||is_object($value)) invalid('Invalid field: '.$key);
  $data[$key]=is_string($value)?trim($value):$value;
 }
 $limits=['name'=>100,'phone'=>30,'email'=>150,'category'=>40,'notes'=>500];
 foreach ($limits as $key=>$limit) if(isset($data[$key]) && strlen((string)$data[$key])>$limit) invalid($key.' is too long.');
 if ($entity==='sections' && strlen((string)$data['name'])>60) invalid('Section name must be at most 60 characters.');
 foreach (['name','category'] as $key) if (isset($data[$key]) && $data[$key]==='') invalid(ucfirst($key).' is required.');
 if ($entity==='customers' && $data['phone']==='') invalid('Customer phone is required.');
 if (isset($data['email']) && $data['email']!=='' && !filter_var($data['email'],FILTER_VALIDATE_EMAIL)) invalid('Enter a valid email address.');
 foreach (['price','hourly_rate','section_price','unit_price'] as $key) if (array_key_exists($key,$data)) {
  if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/',(string)$data[$key])) invalid($key.' must be a nonnegative amount with at most two decimal places.');
 }
 foreach (['role_id','customer_id','section_id','reservation_id','bottle_id','capacity','guests','quantity'] as $key) if (array_key_exists($key,$data)) {
  if (!filter_var($data[$key],FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>1000000]])) invalid($key.' must be a positive whole number.');
 }
 if (array_key_exists('active',$data) && !in_array((string)$data['active'],['0','1'],true)) invalid('Invalid employee status.');
 if ($entity==='reservations') {
  $data['employee_id']=$data['employee_id']===''||$data['employee_id']===null?null:$data['employee_id'];
  if ($data['employee_id']!==null && !filter_var($data['employee_id'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])) invalid('Invalid employee.');
  $date=DateTime::createFromFormat('!Y-m-d',(string)$data['event_date']);
  if (!$date || $date->format('Y-m-d')!==$data['event_date']) invalid('Enter a valid event date.');
  if (!in_array($data['status'],['Booked','Checked in','Cancelled'],true)) invalid('Invalid reservation status.');
  // The section row lock serializes bookings for this section, including simultaneous requests.
  $stmt=$db->prepare('SELECT capacity FROM sections WHERE id=? FOR UPDATE');$stmt->execute([$data['section_id']]);$section=$stmt->fetch();
  if (!$section) invalid('Choose an existing section.');
  if ($data['guests']>$section['capacity']) invalid('Guest count exceeds the section capacity.');
  if ($data['status']!=='Cancelled') {
   $stmt=$db->prepare("SELECT id FROM reservations WHERE section_id=? AND event_date=? AND status<>'Cancelled' AND id<>? LIMIT 1");
   $stmt->execute([$data['section_id'],$data['event_date'],$id?:0]);
   if ($stmt->fetch()) invalid('This section is already booked for that date.');
  }
  if ($data['employee_id']!==null) {
   $stmt=$db->prepare('SELECT active FROM employees WHERE id=?');$stmt->execute([$data['employee_id']]);$employee=$stmt->fetch();
   if (!$employee || !$employee['active']) invalid('Choose an active employee.');
  }
 }
 if ($entity==='sections') {
  if ($method==='PUT') {
   $stmt=$db->prepare('SELECT id FROM sections WHERE id=? FOR UPDATE');$stmt->execute([$id]);
   $stmt=$db->prepare("SELECT MAX(guests) FROM reservations WHERE section_id=? AND status<>'Cancelled'");$stmt->execute([$id]);
   if ((int)$stmt->fetchColumn()>(int)$data['capacity']) invalid('Capacity is below the guest count of an existing reservation.');
  }
 }
 if ($method==='POST') {
  $keys=array_keys($data);$placeholders=implode(',',array_fill(0,count($keys),'?'));
  $stmt=$db->prepare("INSERT INTO $entity (".implode(',',$keys).") VALUES ($placeholders)");$stmt->execute(array_values($data));$id=(int)$db->lastInsertId();
 } else {
  $stmt=$db->prepare("SELECT id FROM $entity WHERE id=? FOR UPDATE");$stmt->execute([$id]);
  if (!$stmt->fetch()) { $db->rollBack();respond(['error'=>'Record not found'],404); }
  $sets=implode(',',array_map(fn($key)=>"$key=?",array_keys($data)));
  $stmt=$db->prepare("UPDATE $entity SET $sets WHERE id=?");$stmt->execute(array_merge(array_values($data),[$id]));
 }
 $db->commit();respond(['message'=>'Record saved','id'=>$id],$method==='POST'?201:200);
} catch (InvalidArgumentException|JsonException $e) {
 if(isset($db)&&$db->inTransaction())$db->rollBack();respond(['error'=>$e instanceof JsonException?'Invalid JSON request.':$e->getMessage()],422);
} catch (PDOException $e) {
 if(isset($db)&&$db->inTransaction())$db->rollBack();
 $code=$e->errorInfo[1]??0;
 if ($code===1062) respond(['error'=>'A record with these unique details already exists.'],409);
 if ($code===1451) respond(['error'=>'This record is used by another record. Remove or reassign its related records first.'],409);
 if ($code===1452) respond(['error'=>'A selected related record no longer exists. Refresh and try again.'],422);
 error_log($e->getMessage());respond(['error'=>'Database request failed. Check MySQL, import schema.sql, and verify config.php.'],503);
} catch (Throwable $e) {
 if(isset($db)&&$db->inTransaction())$db->rollBack();error_log($e->getMessage());respond(['error'=>'Unexpected server error. Check the PHP server log.'],500);
}
