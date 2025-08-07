<?php
/**
 * Paypal SDK integration
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 */


if (!defined('ABSPATH')) {
    exit; 
}

use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Payer;
use PayPal\Api\Amount;
use PayPal\Api\Transaction;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;

class PayPalPayment {
    private $apiContext;

    public function __construct() {
        // Get the current payment mode (sandbox or live)
        $paymentMode = get_option('utk_unified_access_payment_mode');
        
        // Load the appropriate credentials based on the selected mode
        if ($paymentMode === 'live') {
            $clientId = get_option('utk_unified_access_live_client_id');
            $clientSecret = get_option('utk_unified_access_live_secret_key');
        } else {
            // Default to sandbox if not live
            $clientId = get_option('utk_unified_access_sandbox_client_id');
            $clientSecret = get_option('utk_unified_access_sandbox_secret_key');
        }

        // Initialize the PayPal API context with the appropriate credentials
        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                $clientId,
                $clientSecret
            )
        );

        // Set the API context configuration, including the mode (sandbox or live)
        $this->apiContext->setConfig([
            'mode' => $paymentMode, // 'sandbox' or 'live'
        ]);
    }

    public function createPayment($amount,$email,$first_name) {
        $payer = new Payer();
        $payer->setPaymentMethod('paypal');

        $amountObj = new Amount();
        $amountObj->setTotal($amount);
        $amountObj->setCurrency('USD');

        $transaction = new Transaction();
        $transaction->setAmount($amountObj);
        $transaction->setDescription('Payment description');

        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(site_url('/?paypal_action=success&first_name='.$first_name.'&email='.$email))
                     ->setCancelUrl(site_url('/?paypal_action=cancel'));

        $payment = new Payment();
        $payment->setIntent('sale')
                ->setPayer($payer)
                ->setTransactions([$transaction])
                ->setRedirectUrls($redirectUrls);

        try {
            $payment->create($this->apiContext);
            return $payment->getApprovalLink();
        } catch (Exception $ex) {
            return null;
        }
    }

    public function handlePaymentSuccess() {
        if (isset($_GET['paymentId']) && isset($_GET['PayerID'])) {
            $paymentId = $_GET['paymentId'];
            $payerId = $_GET['PayerID'];

            $payment = Payment::get($paymentId, $this->apiContext);

            $execution = new PaymentExecution();
            $execution->setPayerId($payerId);

            try {
                $payment->execute($execution, $this->apiContext);
                return true;
            } catch (Exception $ex) {
                return false;
            }
        }
        return false;
    }

    public function handlePaymentCancel() {
        // Handle payment cancellation
    }

    public function fetchTransactions() {
        try {
            $params = array('count' => 500);
            $transactions = \PayPal\Api\Payment::all($params, $this->apiContext);
            return $transactions->getPayments();
        } catch (Exception $ex) {
            return [];
        }
    }
}

