# HOSTINPL-Credit-Card-Gateway

[English](#english) | [Русский](#russian)

<a name="english"></a>
## English

HOSTINPL 5.6 accept Credit/Debit cards Visa - Mastercard instantly without sign up. USDC/USDT instant payouts.

### Installation Instructions

* In your `application/config.php`
* Enable each gateway, set your own USDC wallet, and set your own PayGate connection (required: the shared api.paygate.to and checkout.paygate.to no longer accept payments). Get your free dedicated API endpoint and connect your checkout domain with the [custom domain guide](https://paygate.to/white-label-api-custom-domain-guide/):
* No domain name? Use the free `workers.dev` address of a Cloudflare worker as your checkout domain, for example `paygate-api.your-subdomain.workers.dev` ([no-domain setup with screenshots](https://paygate.to/white-label-api-custom-domain-guide/#no-domain)).

```php
'paygate_api_domain' => 'api-yourshop-1a2b3c4d5e6f7a8b9c0d1e2f.paygate.to', // your dedicated API endpoint, or your own API domain
'paygate_checkout_domain' => 'checkout.yourdomain.com', // your own checkout domain
'paygatehosted' => '1',
'paygatehosted_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
'alchemypay' => '1',
'alchemypay_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
'mercuryo' => '1',
'mercuryo_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
'moonpay' => '1',
'moonpay_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
```

* Update your controller file in `/application/controllers/account/pay.php`  
  Note that you may need to manually insert the code into the file to avoid losing any current payment gateways in your setup.

* Update your views file in `/application/views/account/pay.php`  
  Note that you may need to manually insert the code into the file to avoid losing any current payment gateways in your setup.

* Add payment logos `/application/public/img/pay/`
* Upload the callback files to `/application/controllers/result/`
* Upload the `paygate` folder to `/application/paygate/` (callback signature check and PayGate's public key: only payments confirmed by PayGate are credited)
* You can add more payment providers by following our [API DOCS](https://paygate.to/instant-payment-gateway/#postman)
* If your currency is not USD you may need to add a currency conversion logic to the callback files or contact our support team for help.

---

<a name="russian"></a>
## Русский

HOSTINPL 5.6 принимает кредитные/дебетовые карты Visa - Mastercard мгновенно без регистрации. Мгновенные выплаты в USDC/USDT.

### Инструкции по установке

* В вашем файле `application/config.php`
* Включите каждый шлюз, установите свой собственный USDC кошелек и своё собственное подключение PayGate (обязательно: общие api.paygate.to и checkout.paygate.to больше не принимают платежи). Получите бесплатный выделенный API-адрес и подключите свой домен оплаты по [руководству по собственному домену](https://paygate.to/white-label-api-custom-domain-guide/):

```php
'paygate_api_domain' => 'api-yourshop-1a2b3c4d5e6f7a8b9c0d1e2f.paygate.to', // ваш выделенный API-адрес или собственный API-домен
'paygate_checkout_domain' => 'checkout.yourdomain.com', // ваш собственный домен оплаты
'paygatehosted' => '1',
'paygatehosted_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
'alchemypay' => '1',
'alchemypay_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
'mercuryo' => '1',
'mercuryo_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
'moonpay' => '1',
'moonpay_wallet' => '0xF977814e90dA44bFA03b6295A0616a897441aceC',
```

* Обновите файл контроллера в `/application/controllers/account/pay.php`  
  Обратите внимание, что вам может потребоваться вручную вставить код в файл, чтобы не потерять текущие платежные шлюзы в вашей настройке.

* Обновите файл представлений в `/application/views/account/pay.php`  
  Обратите внимание, что вам может потребоваться вручную вставить код в файл, чтобы не потерять текущие платежные шлюзы в вашей настройке.

* Добавьте логотипы платежных систем в `/application/public/img/pay/`
* Загрузите файлы обратного вызова в `/application/controllers/result/`
* Загрузите папку `paygate` в `/application/paygate/` (проверка подписи обратного вызова и публичный ключ PayGate: зачисляются только платежи, подтверждённые PayGate)
* Вы можете добавить больше платежных провайдеров, следуя нашей [API-документации](https://paygate.to/instant-payment-gateway/#postman)
* Если ваша валюта не USD, вам может потребоваться добавить логику конвертации валют в файлы обратного вызова или обратиться в нашу службу поддержки за помощью.