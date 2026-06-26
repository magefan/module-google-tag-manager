<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\GoogleTagManager\Plugin\Model;

use Magefan\GoogleTagManager\Model\Config as Subject;
use Magento\Framework\App\RequestInterface;

class Config
{
    /**
     * @var RequestInterface
     */
    private RequestInterface $request;

    /**
     * @param RequestInterface $request
     */
    public function __construct(RequestInterface $request)
    {
        $this->request = $request;
    }

    /**
     * Disable GTM on CMS 404 page when "All Pages Except 404" is configured
     *
     * @param Subject $subject
     * @param bool $result
     * @return bool
     */
    public function afterIsEnabled(Subject $subject, bool $result): bool
    {
        if ($result
            && !$subject->isTrack404Enabled()
            && $this->request->getModuleName() === 'cms'
            && $this->request->getControllerName() === 'noroute'
            && $this->request->getActionName() === 'index'
        ) {
            return false;
        }

        return $result;
    }
}