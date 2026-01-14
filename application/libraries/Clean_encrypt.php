<?php
class Clean_encrypt {
    var $skey     = "SuPerEncKey20100"; // you can change it

    public  function safe_b64encode($string) {
        // Validate input
        if ($string === null || $string === '') {
            log_message('error', 'Clean_encrypt::safe_b64encode() - Empty or null string provided');
            return false;
        }

        try {
            $data = base64_encode($string);
            if ($data === false) {
                log_message('error', 'Clean_encrypt::safe_b64encode() - Base64 encoding failed');
                return false;
            }
            $data = str_replace(array('+','/','='),array('-','_',''),$data);
            return $data;
        } catch (Exception $e) {
            log_message('error', 'Clean_encrypt::safe_b64encode() - Error: ' . $e->getMessage());
            return false;
        }
    }

    public function safe_b64decode($string) {
        // Validate input
        if ($string === null || $string === '') {
            log_message('error', 'Clean_encrypt::safe_b64decode() - Empty or null string provided');
            return false;
        }

        try {
            $data = str_replace(array('-','_'),array('+','/'),$string);
            $mod4 = strlen($data) % 4;
            if ($mod4) {
                $data .= substr('====', $mod4);
            }
            $decoded = base64_decode($data, true); // Strict mode
            if ($decoded === false) {
                log_message('error', 'Clean_encrypt::safe_b64decode() - Base64 decoding failed for input');
                return false;
            }
            return $decoded;
        } catch (Exception $e) {
            log_message('error', 'Clean_encrypt::safe_b64decode() - Error: ' . $e->getMessage());
            return false;
        }
    }

    public  function encode($value){
        // Validate input
        if (!$value) {
            log_message('error', 'Clean_encrypt::encode() - Empty value provided for encryption');
            return false;
        }

        // Check if mcrypt functions exist (deprecated in PHP 7.1, removed in 7.2)
        if (!function_exists('mcrypt_get_iv_size')) {
            log_message('error', 'Clean_encrypt::encode() - mcrypt extension not available. Please use openssl-based encryption instead.');
            return false;
        }

        try {
            $text = $value;
            $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
            if ($iv_size === false) {
                log_message('error', 'Clean_encrypt::encode() - Failed to get IV size');
                return false;
            }

            $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
            if ($iv === false) {
                log_message('error', 'Clean_encrypt::encode() - Failed to create initialization vector');
                return false;
            }

            $crypttext = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $this->skey, $text, MCRYPT_MODE_ECB, $iv);
            if ($crypttext === false) {
                log_message('error', 'Clean_encrypt::encode() - Encryption failed');
                return false;
            }

            $encoded = $this->safe_b64encode($crypttext);
            if ($encoded === false) {
                log_message('error', 'Clean_encrypt::encode() - Failed to encode encrypted data');
                return false;
            }

            return trim($encoded);
        } catch (Exception $e) {
            log_message('error', 'Clean_encrypt::encode() - Error during encryption: ' . $e->getMessage());
            return false;
        }
    }

    public function decode($value){
        // Validate input
        if (!$value) {
            log_message('error', 'Clean_encrypt::decode() - Empty value provided for decryption');
            return false;
        }

        // Check if mcrypt functions exist (deprecated in PHP 7.1, removed in 7.2)
        if (!function_exists('mcrypt_get_iv_size')) {
            log_message('error', 'Clean_encrypt::decode() - mcrypt extension not available. Please use openssl-based encryption instead.');
            return false;
        }

        try {
            $crypttext = $this->safe_b64decode($value);
            if ($crypttext === false) {
                log_message('error', 'Clean_encrypt::decode() - Failed to decode input value');
                return false;
            }

            $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
            if ($iv_size === false) {
                log_message('error', 'Clean_encrypt::decode() - Failed to get IV size');
                return false;
            }

            $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
            if ($iv === false) {
                log_message('error', 'Clean_encrypt::decode() - Failed to create initialization vector');
                return false;
            }

            $decrypttext = mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $this->skey, $crypttext, MCRYPT_MODE_ECB, $iv);
            if ($decrypttext === false) {
                log_message('error', 'Clean_encrypt::decode() - Decryption failed');
                return false;
            }

            return strtolower(trim($decrypttext));
        } catch (Exception $e) {
            log_message('error', 'Clean_encrypt::decode() - Error during decryption: ' . $e->getMessage());
            return false;
        }
    }
}