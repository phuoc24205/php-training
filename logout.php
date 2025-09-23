<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	header('Content-Type: application/json');
	$input = file_get_contents('php://input');
	$data = json_decode($input, true);

	
	@session_start();
	if (session_status() === PHP_SESSION_ACTIVE) {
		session_unset();
		session_destroy();
	}

	if (!$data || empty($data['token'])) {
		echo json_encode(['success' => false, 'message' => 'no token']);
		exit;
	}

	$token = preg_replace('/[^a-f0-9]/', '', $data['token']);
	if ($token === '') {
		echo json_encode(['success' => false, 'message' => 'invalid token']);
		exit;
	}

	try {
		$redis = new Redis();
		$redis->connect('web-redis', 6379);
		$key = "auth:$token";
		$redis->del($key);
	} catch (Exception $e) {
		
		echo json_encode(['success' => false, 'message' => 'redis error']);
		exit;
	}

	echo json_encode(['success' => true]);
	exit;
}


header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Logging out...</title>
</head>
<body>
<p>Logging out...</p>
<script>
(function(){
	try {
		var token = null;
		try { token = localStorage.getItem('token'); } catch(e) { token = null; }

		
		if (token) {
			fetch('logout.php', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ token: token })
			}).catch(function(){ })
			  .finally(function(){
				  try { localStorage.removeItem('token'); } catch(e){}
				  
				  try { localStorage.removeItem('auth'); } catch(e){}
				  window.location.href = 'login.php';
			  });
		} else {
			
			try { localStorage.removeItem('token'); } catch(e){}
			try { localStorage.removeItem('auth'); } catch(e){}
			window.location.href = 'login.php';
		}
	} catch (e) {
		window.location.href = 'login.php';
	}
})();
</script>
</body>
</html>