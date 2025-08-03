<?php

class Fake {
    
    private static $firstNames = [
        'James', 'John', 'Robert', 'Michael', 'William', 'David', 'Richard', 'Joseph', 'Thomas', 'Christopher',
        'Charles', 'Daniel', 'Matthew', 'Anthony', 'Mark', 'Donald', 'Steven', 'Paul', 'Andrew', 'Joshua',
        'Kenneth', 'Kevin', 'Brian', 'George', 'Timothy', 'Ronald', 'Jason', 'Edward', 'Jeffrey', 'Ryan',
        'Jacob', 'Gary', 'Nicholas', 'Eric', 'Jonathan', 'Stephen', 'Larry', 'Justin', 'Scott', 'Brandon'
    ];
    
    private static $lastNames = [
        'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez',
        'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin',
        'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson',
        'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores'
    ];
    
    private static $streets = [
        'Main St', 'Oak Ave', 'Pine St', 'Maple Ave', 'Cedar St', 'Elm St', 'Washington Ave', 'Park Ave',
        'Lincoln St', 'Jefferson Ave', 'Madison St', 'Jackson Ave', 'Franklin St', 'Roosevelt Ave', 'Wilson St',
        'Adams Ave', 'Monroe St', 'Taylor Ave', 'Harrison St', 'Tyler Ave', 'Polk St', 'Fillmore Ave',
        'Pierce St', 'Buchanan Ave', 'Lincoln Ave', 'Johnson St', 'Grant Ave', 'Hayes St', 'Garfield Ave'
    ];
    
    private static $cities = [
        'New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego',
        'Dallas', 'San Jose', 'Austin', 'Jacksonville', 'Fort Worth', 'Columbus', 'Charlotte', 'San Francisco',
        'Indianapolis', 'Seattle', 'Denver', 'Washington', 'Boston', 'El Paso', 'Nashville', 'Detroit',
        'Oklahoma City', 'Portland', 'Las Vegas', 'Memphis', 'Louisville', 'Baltimore', 'Milwaukee', 'Albuquerque'
    ];
    
    private static $states = [
        'AL' => ['name' => 'Alabama', 'id' => '1'],
        'AK' => ['name' => 'Alaska', 'id' => '2'],
        'AZ' => ['name' => 'Arizona', 'id' => '3'],
        'AR' => ['name' => 'Arkansas', 'id' => '4'],
        'CA' => ['name' => 'California', 'id' => '5'],
        'CO' => ['name' => 'Colorado', 'id' => '6'],
        'CT' => ['name' => 'Connecticut', 'id' => '7'],
        'DE' => ['name' => 'Delaware', 'id' => '8'],
        'FL' => ['name' => 'Florida', 'id' => '18'],
        'GA' => ['name' => 'Georgia', 'id' => '10'],
        'HI' => ['name' => 'Hawaii', 'id' => '11'],
        'ID' => ['name' => 'Idaho', 'id' => '12'],
        'IL' => ['name' => 'Illinois', 'id' => '13'],
        'IN' => ['name' => 'Indiana', 'id' => '14'],
        'IA' => ['name' => 'Iowa', 'id' => '15'],
        'KS' => ['name' => 'Kansas', 'id' => '16'],
        'KY' => ['name' => 'Kentucky', 'id' => '17'],
        'LA' => ['name' => 'Louisiana', 'id' => '18'],
        'ME' => ['name' => 'Maine', 'id' => '19'],
        'MD' => ['name' => 'Maryland', 'id' => '20'],
        'MA' => ['name' => 'Massachusetts', 'id' => '21'],
        'MI' => ['name' => 'Michigan', 'id' => '22'],
        'MN' => ['name' => 'Minnesota', 'id' => '23'],
        'MS' => ['name' => 'Mississippi', 'id' => '24'],
        'MO' => ['name' => 'Missouri', 'id' => '25'],
        'MT' => ['name' => 'Montana', 'id' => '26'],
        'NE' => ['name' => 'Nebraska', 'id' => '27'],
        'NV' => ['name' => 'Nevada', 'id' => '28'],
        'NH' => ['name' => 'New Hampshire', 'id' => '29'],
        'NJ' => ['name' => 'New Jersey', 'id' => '30'],
        'NM' => ['name' => 'New Mexico', 'id' => '31'],
        'NY' => ['name' => 'New York', 'id' => '43'],
        'NC' => ['name' => 'North Carolina', 'id' => '33'],
        'ND' => ['name' => 'North Dakota', 'id' => '34'],
        'OH' => ['name' => 'Ohio', 'id' => '35'],
        'OK' => ['name' => 'Oklahoma', 'id' => '36'],
        'OR' => ['name' => 'Oregon', 'id' => '37'],
        'PA' => ['name' => 'Pennsylvania', 'id' => '38'],
        'RI' => ['name' => 'Rhode Island', 'id' => '39'],
        'SC' => ['name' => 'South Carolina', 'id' => '40'],
        'SD' => ['name' => 'South Dakota', 'id' => '41'],
        'TN' => ['name' => 'Tennessee', 'id' => '42'],
        'TX' => ['name' => 'Texas', 'id' => '43'],
        'UT' => ['name' => 'Utah', 'id' => '44'],
        'VT' => ['name' => 'Vermont', 'id' => '45'],
        'VA' => ['name' => 'Virginia', 'id' => '46'],
        'WA' => ['name' => 'Washington', 'id' => '47'],
        'WV' => ['name' => 'West Virginia', 'id' => '48'],
        'WI' => ['name' => 'Wisconsin', 'id' => '49'],
        'WY' => ['name' => 'Wyoming', 'id' => '50']
    ];
    
    public static function GetUser($country = 'US') {
        $firstName = self::$firstNames[array_rand(self::$firstNames)];
        $lastName = self::$lastNames[array_rand(self::$lastNames)];
        $username = strtolower($firstName . $lastName . rand(100, 999));
        $email = $username . '@' . ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'][array_rand(['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'])];
        $password = self::generatePassword();
        
        $streetNumber = rand(100, 9999);
        $street = $streetNumber . ' ' . self::$streets[array_rand(self::$streets)];
        $city = self::$cities[array_rand(self::$cities)];
        
        $stateKeys = array_keys(self::$states);
        $stateCode = $stateKeys[array_rand($stateKeys)];
        $state = self::$states[$stateCode]['name'];
        $state_id = self::$states[$stateCode]['id'];
        
        $zip = str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT);
        
        $phone = self::generatePhone();
        
        $userAgent = self::generateUserAgent();
        
        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'phone' => [
                'format1' => $phone['format1'],
                'format2' => $phone['format2']
            ],
            'street' => $street,
            'city' => $city,
            'state' => $state,
            'state_id' => $state_id,
            'zip' => $zip,
            'country' => 'United States',
            'iso2' => 'US',
            'userAgent' => $userAgent
        ];
    }
    
    private static function generatePassword($length = 12) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $password;
    }
    
    private static function generatePhone() {
        $areaCode = rand(200, 999);
        $exchange = rand(200, 999);
        $number = rand(1000, 9999);
        
        return [
            'format1' => "($areaCode) $exchange-$number",
            'format2' => "$areaCode$exchange$number"
        ];
    }
    
    private static function generateUserAgent() {
        $browsers = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:131.0) Gecko/20100101 Firefox/131.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Safari/605.1.15'
        ];
        
        return $browsers[array_rand($browsers)];
    }
}
