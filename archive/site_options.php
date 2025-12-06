<?php
global $USER;

return [
	'USER_ID'                     => (int)$USER->GetId(),
	'SITE_ID'                     => SITE_ID,
	'DOMAIN'                      => 'https://' . SITE_SERVER_NAME,
	'SITE_TEMPLATE_PATH'          => SITE_TEMPLATE_PATH,
	'API_URL'                     => '/api/',
	'SITE_DIR'                    => '/',
	'SCROLLTOTOP_TYPE'            => 'ROUND_COLOR',
	'SCROLLTOTOP_POSITION'        => 'PADDING',
	'SCROLLTOTOP_POSITION_RIGHT'  => '',
	'SCROLLTOTOP_POSITION_BOTTOM' => '',
	'USE_FORMS_GOALS' 				=> 'NONE',
	'USE_LAZY_LOAD' 				=> 'N',
	'PHONE_MASK'                  => '+7 (999) 999-99-99',
	'VALIDATE_PHONE_MASK'         => '^[+]7 [(][0-9]{3}[)] [0-9]{3}[-][0-9]{2}[-][0-9]{2}$',
	'VALIDATE_FILE_EXT'           => 'png|jpg|jpeg|gif|svg|doc|docx|xls|xlsx|txt|pdf|odt|rtf',
];