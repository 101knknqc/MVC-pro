<?php
    class functions {
        public static function hydrate($class, $data) : void {
            foreach ($data as $key => $value) {
                $method = 'set_' . $key;
                if (method_exists($class, $method)) {
                    $class->$method($value);
                }
            }
        }

        public static function dateTime($date) {
            return new DateTime($date);
        }

        public static function remainingDays($date) {
            $origin = new DateTimeImmutable("now");
            $target = new DateTimeImmutable($date);
            $interval = $origin->diff($target);
            return $interval->format('%a');
        }

        public static function redirectTo($url) {
            if(filter_var($url, FILTER_VALIDATE_URL)) {
                header("Location: $url");
            } else header("Location: ".SITE_URL."/$url");
            die();
        }


        public static function calculateVat(float $price, $vatRate = 20) { // Default 20% of VAT
            $vatAmount = round($price * ($vatRate/100), 2);
            $totalPrice = round($vatAmount + $price, 2);
            return [
                "total" => $totalPrice,
                "amount" => $vatAmount,
                "rate" => $vatRate
            ];
        }

        public static function getAllCountries() {
            include("Includes/countries.php");
            return $countries;
        }

        /////////////// CODE NOT BY ME AND/OR EDITED (Checked safe)

        public static function is_valid_domain_name($domain_name) {
            return (preg_match("/^([a-z\d](-*[a-z\d])*)(\.([a-z\d](-*[a-z\d])*))*$/i", $domain_name) //valid chars check
                    && preg_match("/^.{1,253}$/", $domain_name) //overall length check
                    && preg_match("/^[^\.]{1,63}(\.[^\.]{1,63})*$/", $domain_name)   ); //length of each label
        }

        function ucname($string) {
            $string =ucwords(strtolower($string));
        
            foreach (array('-', '\'') as $delimiter) {
              if (strpos($string, $delimiter)!==false) {
                $string =implode($delimiter, array_map('ucfirst', explode($delimiter, $string)));
              }
            }
            return $string;
        }

        public static function getHumanTiming(string $date) {
            $time = time() - strtotime($date);
            $time = ($time<1)? 1 : $time;
            $tokens = array (
                    31536000 => 'year',
                    2592000 => 'month',
                    604800 => 'week',
                    86400 => 'day',
                    3600 => 'hour',
                    60 => 'minute',
                    1 => 'second'
            );
            foreach ($tokens as $unit => $text) {
                    if ($time < $unit) continue;
                    $numberOfUnits = floor($time / $unit);
                    return $numberOfUnits.' '.$text.(($numberOfUnits>1&&$text!="mois")?'s':'');
            }
        }
        function showBBcodes($text) {
	
            // NOTE : I had to update this sample code with below line to prevent obvious attacks as pointed out by many users.
            // Always ensure that user inputs are scanned and filtered properly.
            $text  = htmlspecialchars($text, ENT_QUOTES, "UTF-8");
        
            // BBcode array
            $find = array(
                '~\[b\](.*?)\[/b\]~s',
                '~\[i\](.*?)\[/i\]~s',
                '~\[u\](.*?)\[/u\]~s',
                '~\[quote\](.*?)\[/quote\]~s',
                '~\[size=(.*?)\](.*?)\[/size\]~s',
                '~\[color=(.*?)\](.*?)\[/color\]~s',
                '~\[url\]((?:ftp|https?)://.*?)\[/url\]~s',
                '~\[img\](https?://.*?\.(?:jpg|jpeg|gif|png|bmp))\[/img\]~s'
            );
        
            // HTML tags to replace BBcode
            $replace = array(
                '<b>$1</b>',
                '<i>$1</i>',
                '<span style="text-decoration:underline;">$1</span>',
                '<pre>$1</'.'pre>',
                '<span style="font-size:$1px;">$2</span>',
                '<span style="color:$1;">$2</span>',
                '<a href="$1">$1</a>',
                '<img src="$1" alt="" />'
            );
        
            // Replacing the BBcodes with corresponding HTML tags
            return preg_replace($find,$replace,$text);
        }
        
    }
?>