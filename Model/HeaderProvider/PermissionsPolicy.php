<?php
declare(strict_types=1);

namespace DigitalSpyders\SecurityHeaders\Model\HeaderProvider;

use Magento\Framework\App\Response\HeaderProvider\AbstractHeaderProvider;

class PermissionsPolicy extends AbstractHeaderProvider
{
    protected $headerName = 'Permissions-Policy';
    
    protected $headerValue = 'geolocation=(), microphone=(), camera=()';
    
    public function __construct(string $permissionsPolicy = 'geolocation=(), microphone=(), camera=()')
    {
        $this->headerValue = $permissionsPolicy;
    }
}
