<?php
declare(strict_types=1);

namespace DigitalSpyders\SecurityHeaders\Model\HeaderProvider;

use Magento\Framework\App\Response\HeaderProvider\AbstractHeaderProvider;

class ReferrerPolicy extends AbstractHeaderProvider
{
    protected $headerName = 'Referrer-Policy';
    
    protected $headerValue = 'strict-origin-when-cross-origin';
    
    public function __construct(string $referrerPolicy = 'strict-origin-when-cross-origin')
    {
        $this->headerValue = $referrerPolicy;
    }
}
