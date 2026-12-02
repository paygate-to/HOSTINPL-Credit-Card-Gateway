<?php
class payController extends Controller {
	public function index() {
		$this->document->setActiveSection('account');
		$this->document->setActiveItem('pay');
		
		if(!$this->user->isLogged()) {
			$this->session->data['error'] = "Вы не авторизированы!";
			$this->response->redirect($this->config->url . 'account/login');
		}
		if($this->user->getAccessLevel() < 0) {
			$this->session->data['error'] = "У вас нет доступа к данному разделу!";
			$this->response->redirect($this->config->url);
		}
		$this->load->model('users');
		$paygatehosted = $this->config->paygatehosted;
		$mercuryo = $this->config->mercuryo;
		$alchemypay = $this->config->alchemypay;
		$moonpay = $this->config->moonpay;
		$this->data['paygatehosted'] = $paygatehosted;
		$this->data['mercuryo'] = $mercuryo;
		$this->data['alchemypay'] = $alchemypay;
		$this->data['moonpay'] = $moonpay;
		$this->getChild(array('common/header', 'common/footer'));
		return $this->load->view('account/pay', $this->data);
	}
	
	public function paygatehosted() {
    if(!$this->user->isLogged()) {  
        $this->data['status'] = "error";
        $this->data['error'] = "Вы не авторизированы!";
        return json_encode($this->data);
    }
    if($this->user->getAccessLevel() < 1) {
        $this->data['status'] = "error";
        $this->data['error'] = "У вас нет доступа к данному разделу!";
        return json_encode($this->data);
    }
    
    $this->load->model('invoices');

    if($this->request->server['REQUEST_METHOD'] == 'POST') {
        if($this->config->paygatehosted == 1) {
            // Your own PayGate connection is required: the shared api.paygate.to / checkout.paygate.to no longer accept payments
            $apiHost = $this->paygateApiHost();
            $checkoutHost = $this->paygateCheckoutHost();
            if ($apiHost === '' || $checkoutHost === '') {
                $this->data['status'] = "error";
                $this->data['error'] = "Платежная система ещё не настроена. Выберите другой способ оплаты или свяжитесь с нами.";
                return json_encode($this->data);
            }
            $amount = number_format($this->request->post['ammount'], 2, '.', '');
            $walletAddress = $this->config->paygatehosted_wallet;
            $userId = $this->user->getId();
            $email = $this->user->getEmail();
            
            $invoiceData = array(
                'user_id' => $userId,
                'invoice_ammount' => $amount,
                'invoice_status' => 0,
                'system' => "Paygatehosted"
            );
            $invId = $this->invoicesModel->createInvoice($invoiceData);
            
            $callbackUrl = "http://" . $_SERVER['HTTP_HOST'] . "/result/paygatehosted?invoice_id=" . $invId;
            
            // Generate payment wallet
            $walletResponse = file_get_contents('https://' . $apiHost . '/control/wallet.php?address=' . $walletAddress .'&callback=' . urlencode($callbackUrl));
            $walletData = json_decode($walletResponse, true);
            
            if (!$walletData || !isset($walletData['address_in'])) {
                $this->data['status'] = "error";
                $this->data['error'] = "Error generating payment wallet";
                return json_encode($this->data);
            }
            
           $paymentUrl = 'https://' . $checkoutHost . '/pay.php?address=' . $walletData['address_in'] . '&amount=' . $amount . '&email=' . urlencode($email) . '&currency=USD' . '&domain=' . rawurlencode($checkoutHost);
            
            $this->data['status'] = "success";
            $this->data['url'] = $paymentUrl;
            
        } else {
            $this->data['status'] = "error";
            $this->data['error'] = "Данная платежная система отключена!";
        }
    }
    return json_encode($this->data);
}

public function moonpay() {
    if(!$this->user->isLogged()) {  
        $this->data['status'] = "error";
        $this->data['error'] = "Вы не авторизированы!";
        return json_encode($this->data);
    }
    if($this->user->getAccessLevel() < 1) {
        $this->data['status'] = "error";
        $this->data['error'] = "У вас нет доступа к данному разделу!";
        return json_encode($this->data);
    }
    
    $this->load->model('invoices');

    if($this->request->server['REQUEST_METHOD'] == 'POST') {
        if($this->config->moonpay == 1) {
            // Your own PayGate connection is required: the shared api.paygate.to / checkout.paygate.to no longer accept payments
            $apiHost = $this->paygateApiHost();
            $checkoutHost = $this->paygateCheckoutHost();
            if ($apiHost === '' || $checkoutHost === '') {
                $this->data['status'] = "error";
                $this->data['error'] = "Платежная система ещё не настроена. Выберите другой способ оплаты или свяжитесь с нами.";
                return json_encode($this->data);
            }
            $amount = number_format($this->request->post['ammount'], 2, '.', '');
            $walletAddress = $this->config->moonpay_wallet;
            $userId = $this->user->getId();
            $email = $this->user->getEmail();
            
            $invoiceData = array(
                'user_id' => $userId,
                'invoice_ammount' => $amount,
                'invoice_status' => 0,
                'system' => "Paygatehosted"
            );
            $invId = $this->invoicesModel->createInvoice($invoiceData);
            
            $callbackUrl = "http://" . $_SERVER['HTTP_HOST'] . "/result/moonpay?invoice_id=" . $invId;
            
            // Generate payment wallet
            $walletResponse = file_get_contents('https://' . $apiHost . '/control/wallet.php?address=' . $walletAddress .'&callback=' . urlencode($callbackUrl));
            $walletData = json_decode($walletResponse, true);
            
            if (!$walletData || !isset($walletData['address_in'])) {
                $this->data['status'] = "error";
                $this->data['error'] = "Error generating payment wallet";
                return json_encode($this->data);
            }
            
           $paymentUrl = 'https://' . $checkoutHost . '/process-payment.php?address=' . $walletData['address_in'] . '&amount=' . $amount . '&provider=moonpay&email=' . urlencode($email) . '&currency=USD';
            
            $this->data['status'] = "success";
            $this->data['url'] = $paymentUrl;
            
        } else {
            $this->data['status'] = "error";
            $this->data['error'] = "Данная платежная система отключена!";
        }
    }
    return json_encode($this->data);
}

public function mercuryo() {
    if(!$this->user->isLogged()) {  
        $this->data['status'] = "error";
        $this->data['error'] = "Вы не авторизированы!";
        return json_encode($this->data);
    }
    if($this->user->getAccessLevel() < 1) {
        $this->data['status'] = "error";
        $this->data['error'] = "У вас нет доступа к данному разделу!";
        return json_encode($this->data);
    }
    
    $this->load->model('invoices');

    if($this->request->server['REQUEST_METHOD'] == 'POST') {
        if($this->config->mercuryo == 1) {
            // Your own PayGate connection is required: the shared api.paygate.to / checkout.paygate.to no longer accept payments
            $apiHost = $this->paygateApiHost();
            $checkoutHost = $this->paygateCheckoutHost();
            if ($apiHost === '' || $checkoutHost === '') {
                $this->data['status'] = "error";
                $this->data['error'] = "Платежная система ещё не настроена. Выберите другой способ оплаты или свяжитесь с нами.";
                return json_encode($this->data);
            }
            $amount = number_format($this->request->post['ammount'], 2, '.', '');
            $walletAddress = $this->config->mercuryo_wallet;
            $userId = $this->user->getId();
            $email = $this->user->getEmail();
            
            $invoiceData = array(
                'user_id' => $userId,
                'invoice_ammount' => $amount,
                'invoice_status' => 0,
                'system' => "Paygatehosted"
            );
            $invId = $this->invoicesModel->createInvoice($invoiceData);
            
            $callbackUrl = "http://" . $_SERVER['HTTP_HOST'] . "/result/mercuryo?invoice_id=" . $invId;
            
            // Generate payment wallet
            $walletResponse = file_get_contents('https://' . $apiHost . '/control/wallet.php?address=' . $walletAddress .'&callback=' . urlencode($callbackUrl));
            $walletData = json_decode($walletResponse, true);
            
            if (!$walletData || !isset($walletData['address_in'])) {
                $this->data['status'] = "error";
                $this->data['error'] = "Error generating payment wallet";
                return json_encode($this->data);
            }
            
           $paymentUrl = 'https://' . $checkoutHost . '/process-payment.php?address=' . $walletData['address_in'] . '&amount=' . $amount . '&provider=mercuryo&email=' . urlencode($email) . '&currency=USD';
            
            $this->data['status'] = "success";
            $this->data['url'] = $paymentUrl;
            
        } else {
            $this->data['status'] = "error";
            $this->data['error'] = "Данная платежная система отключена!";
        }
    }
    return json_encode($this->data);
}

public function alchemypay() {
    if(!$this->user->isLogged()) {  
        $this->data['status'] = "error";
        $this->data['error'] = "Вы не авторизированы!";
        return json_encode($this->data);
    }
    if($this->user->getAccessLevel() < 1) {
        $this->data['status'] = "error";
        $this->data['error'] = "У вас нет доступа к данному разделу!";
        return json_encode($this->data);
    }
    
    $this->load->model('invoices');

    if($this->request->server['REQUEST_METHOD'] == 'POST') {
        if($this->config->alchemypay == 1) {
            // Your own PayGate connection is required: the shared api.paygate.to / checkout.paygate.to no longer accept payments
            $apiHost = $this->paygateApiHost();
            $checkoutHost = $this->paygateCheckoutHost();
            if ($apiHost === '' || $checkoutHost === '') {
                $this->data['status'] = "error";
                $this->data['error'] = "Платежная система ещё не настроена. Выберите другой способ оплаты или свяжитесь с нами.";
                return json_encode($this->data);
            }
            $amount = number_format($this->request->post['ammount'], 2, '.', '');
            $walletAddress = $this->config->alchemypay_wallet;
            $userId = $this->user->getId();
            $email = $this->user->getEmail();
            
            $invoiceData = array(
                'user_id' => $userId,
                'invoice_ammount' => $amount,
                'invoice_status' => 0,
                'system' => "Paygatehosted"
            );
            $invId = $this->invoicesModel->createInvoice($invoiceData);
            
            $callbackUrl = "http://" . $_SERVER['HTTP_HOST'] . "/result/alchemypay?invoice_id=" . $invId;
            
            // Generate payment wallet
            $walletResponse = file_get_contents('https://' . $apiHost . '/control/wallet.php?address=' . $walletAddress .'&callback=' . urlencode($callbackUrl));
            $walletData = json_decode($walletResponse, true);
            
            if (!$walletData || !isset($walletData['address_in'])) {
                $this->data['status'] = "error";
                $this->data['error'] = "Error generating payment wallet";
                return json_encode($this->data);
            }
            
           $paymentUrl = 'https://' . $checkoutHost . '/process-payment.php?address=' . $walletData['address_in'] . '&amount=' . $amount . '&provider=alchemypay&email=' . urlencode($email) . '&currency=USD';
            
            $this->data['status'] = "success";
            $this->data['url'] = $paymentUrl;
            
        } else {
            $this->data['status'] = "error";
            $this->data['error'] = "Данная платежная система отключена!";
        }
    }
    return json_encode($this->data);
}


	
	private function validatePOST() {
	
		$this->load->library('validate');
		
		$validateLib = new validateLibrary();
		
		$result = null;
		
		$ammount = @$this->request->post['ammount'];
		if(!$validateLib->money($ammount)) {
			$result = "Укажите сумму пополнения в допустимом формате!";
		}
		elseif(10 > $ammount || $ammount > 5000) {
			$result = "Укажите сумму от 10 до 5000 рублей!";
		}
		return $result;
	}

	/**
	 * API host: your dedicated PayGate API endpoint (api-….paygate.to) or your own API domain
	 * ('paygate_api_domain' in config.php). '' when not set or a shared PayGate address.
	 */
	private function paygateApiHost() {
		$host = $this->paygateCleanHost(isset($this->config->paygate_api_domain) ? $this->config->paygate_api_domain : '');
		if (preg_match('/^api-(?:[a-z0-9]{1,34}-)?[0-9a-f]{24}\.paygate\.to$/', $host)) {
			return $host;
		}
		return $this->paygateIsPaygateHost($host) ? '' : $host;
	}

	/**
	 * Your own checkout domain ('paygate_checkout_domain' in config.php). PayGate addresses such as
	 * checkout.paygate.to are not accepted: '' when not set.
	 */
	private function paygateCheckoutHost() {
		$host = $this->paygateCleanHost(isset($this->config->paygate_checkout_domain) ? $this->config->paygate_checkout_domain : '');
		return $this->paygateIsPaygateHost($host) ? '' : $host;
	}

	private function paygateCleanHost($value) {
		$host = strtolower(trim((string) $value));
		$host = preg_replace('#^https?://#', '', $host);
		$host = rtrim(explode('/', $host, 2)[0], '.');
		return preg_match('/^(?=.{1,253}$)([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/', $host) ? $host : '';
	}

	private function paygateIsPaygateHost($host) {
		return $host === 'paygate.to' || $host === 'paygate.sbs' || (bool) preg_match('/\.paygate\.(to|sbs)$/', $host);
	}
}
?>
