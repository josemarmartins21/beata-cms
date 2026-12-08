<?php

namespace App\Exceptions;

use Exception;

class InvalidStatusForExclusionOfWebsiteSettingException extends Exception
{
    public function __construct()
    {
        parent::__construct('A configuração deve ser desabilitada para só assim ser excluida!', 422);
    }
}
