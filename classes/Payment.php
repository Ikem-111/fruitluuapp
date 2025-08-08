<?php
require_once "Db.php";

class Payment extends Db{

     private $conn;

    public function __construct(){

        $this->conn = $this->connect();

    }
    public function paystack_verify_step2($payref){
        $url = "https://api.paystack.co/transaction/verify/$payref";

         $headers=[
            'Content-Type: application/json',
            "Authorization: Bearer sk_test_590785df949a5fbee14bbca51261e811b03e3d1d"
        ];

        #step 1 initialize
        $curlobj = curl_init($url);
        #step2: set options
        curl_setopt($curlobj, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curlobj, CURLOPT_HTTPHEADER,$headers);
        curl_setopt($curlobj, CURLOPT_SSL_VERIFYPEER,false);
        #step3 Execute & receive response
        $apirsp = curl_exec($curlobj);
        #step 4 & 5:
           if ($apirsp) {
            curl_close($curlobj);
            return json_decode($apirsp);//response from paystack e.g authorization url created , invalid amount, invalid key etc
        } else {
            $r = curl_error($curlobj);
            //echo $r
            $_SESSION['custerror'] = $r;
            return false;
        }

    }
    public function paystack_initialize_step1($email,$amount,$payref){
        //we want to recive the url for the payment page.
        $url = "https://api.paystack.co/transaction/initialize";
        $fields = [
                    'email' => $email,
                    'amount' => $amount * 100,
                    'reference' => $payref,
                    'callback_url' => 'http://localhost/fruitluu!!!!!/paylanding.php'
                ];
        $headers=[
            'Content-Type: application/json',
            "Authorization: Bearer sk_test_590785df949a5fbee14bbca51261e811b03e3d1d"
        ];
        #step 1 initialize curl
        $curlobj = curl_init($url);
        #step2: set options
        curl_setopt($curlobj, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curlobj, CURLOPT_POSTFIELDS, json_encode($fields));
        curl_setopt($curlobj, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curlobj, CURLOPT_HTTPHEADER,$headers);
        curl_setopt($curlobj, CURLOPT_SSL_VERIFYPEER,false);//localhost is not https
        #step3 Execute & receive response
        $apirsp = curl_exec($curlobj);
        #step 4 
        if ($apirsp) {
            curl_close($curlobj);
            return json_decode($apirsp);//response from paystack e.g authorization url created , invalid amount, invalid key etc
        } else {
            $r = curl_error($curlobj);
            //echo $r
            $_SESSION['custerror'] = $r;
            return false;
        }
        


    }


    public function update_payment($ref,$status,$response){

    try {
        $sql = "UPDATE payment set pay_status =?,pay_data=? WHERE pay_ref=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$status,$response,$ref]);
        return true;

    } catch(PDOException $e){
        // echo $e->getMessage();
        return false;
    }
}
}









?>