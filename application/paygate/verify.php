<?php
/**
 * PayGate.to callback signature check (X-PayGate-Signature / X-PayGate-Key-Id, RSA-SHA256).
 * The signed string is the registered callback URL up to "?" plus "?" and the query string exactly as received.
 * https://paygate.to/docs/payment-gateway-api/#callback-event
 *
 * @param string $name callback name: paygatehosted, moonpay, mercuryo or alchemypay
 * @return bool true only for a callback signed by PayGate.to
 */
function paygate_verify_callback($name) {
	$signature = isset($_SERVER['HTTP_X_PAYGATE_SIGNATURE']) ? trim($_SERVER['HTTP_X_PAYGATE_SIGNATURE']) : '';
	$keyId = isset($_SERVER['HTTP_X_PAYGATE_KEY_ID']) ? trim($_SERVER['HTTP_X_PAYGATE_KEY_ID']) : 'v1';
	if ($signature === '' || !function_exists('openssl_verify') || !preg_match('/^[A-Za-z0-9_-]{1,32}$/', $keyId)) {
		return false;
	}
	$pemFile = dirname(__FILE__) . '/keys/paygate_callback_public_' . $keyId . '.pem';
	$publicKey = is_readable($pemFile) ? openssl_pkey_get_public(file_get_contents($pemFile)) : false;
	$raw = base64_decode($signature, true);
	if ($publicKey === false || $raw === false || $raw === '') {
		return false;
	}
	// Same address as registered in account/pay.php: "http://" . HTTP_HOST . "/result/<name>?invoice_id=..."
	$uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
	$pos = strpos($uri, '?');
	$query = $pos === false ? '' : substr($uri, $pos + 1);
	$signed = 'http://' . $_SERVER['HTTP_HOST'] . '/result/' . $name . ($query === '' ? '' : '?' . $query);

	return openssl_verify($signed, $raw, $publicKey, OPENSSL_ALGO_SHA256) === 1;
}
