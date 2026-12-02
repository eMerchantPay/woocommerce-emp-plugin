<?php

/**
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NON-INFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @author      emerchantpay
 * @copyright   Copyright (C) 2015-2026 emerchantpay Ltd.
 * @license     http://opensource.org/licenses/MIT The MIT License
 */

namespace Genesis\Api\Request\NonFinancial\Reconcile;

use Genesis\Api\Request\Base\NonFinancial\Reconcile\BaseRequest;
use Genesis\Api\Traits\Request\NonFinancial\DateAttributes;
use Genesis\Exceptions\EnvironmentNotSet;
use Genesis\Exceptions\ErrorParameter;
use Genesis\Utils\Common as CommonUtils;

/**
 * Reconcile request by Date Range
 *
 * @package    Genesis
 * @subpackage Request
 */
class DateRange extends BaseRequest
{
    use DateAttributes;

    /**
     * Maximum allowed range between start_date and end_date for terminal-based requests (7 days)
     */
    const MAX_RANGE_SECONDS = 604800;

    /**
     * Maximum allowed range between start_date and end_date when routed through
     * the Smart Router / terminal-less (1 day)
     */
    const MAX_RANGE_SECONDS_SMART_ROUTER = 86400;

    /**
     * the page within the paginated result
     *
     * default: 1
     *
     * @var int
     */
    protected $page;

    /**
     * Set the per-request configuration
     *
     * @return void
     *
     * @throws EnvironmentNotSet
     */
    protected function initConfiguration()
    {
        $this->path = 'reconcile/by_date';

        parent::initConfiguration();
    }

    /**
     * Set the required fields
     *
     * @return void
     */
    protected function setRequiredFields()
    {
        $requiredFields = [
            'start_date',
            'end_date'
        ];

        $this->requiredFields = CommonUtils::createArrayObject($requiredFields);
    }

    /**
     * Validate the request requirements
     *
     * @return void
     *
     * @throws ErrorParameter
     */
    protected function checkRequirements()
    {
        parent::checkRequirements();

        $this->validateDateRange();
    }

    /**
     * Create the request's Tree structure
     *
     * @return void
     */
    protected function populateStructure()
    {
        $treeStructure = [
            'reconcile' => [
                'start_date' => $this->getStartDate(),
                'end_date'   => $this->getEndDate(),
                'page'       => $this->page
            ]
        ];

        $this->treeStructure = CommonUtils::createArrayObject($treeStructure);
    }

    /**
     * Validate date ordering and the maximum allowed range
     *
     * @return void
     *
     * @throws ErrorParameter
     */
    private function validateDateRange()
    {
        if (!$this->start_date || !$this->end_date) {
            return;
        }

        if ($this->end_date < $this->start_date) {
            throw new ErrorParameter(
                'Invalid date range! Start Date should be smaller than End Date.'
            );
        }

        $maxRange = $this->isSmartRouterActive() ?
            self::MAX_RANGE_SECONDS_SMART_ROUTER : self::MAX_RANGE_SECONDS;

        if ($this->end_date->getTimestamp() - $this->start_date->getTimestamp() > $maxRange) {
            throw new ErrorParameter(
                'Max difference between start_date and end_date is ' .
                ($maxRange / 86400) . ' day(s)'
            );
        }
    }
}
