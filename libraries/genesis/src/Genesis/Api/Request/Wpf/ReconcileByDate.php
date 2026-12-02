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

namespace Genesis\Api\Request\Wpf;

use Genesis\Api\Request;
use Genesis\Api\Traits\Request\NonFinancial\DateAttributes;
use Genesis\Exceptions\ErrorParameter;
use Genesis\Utils\Common as CommonUtils;

/**
 * Web-Payment-Form Reconcile by Date Range
 *
 * Returns the WPF payments created within a date and time range (paginated).
 *
 * @package    Genesis
 * @subpackage Request
 *
 * @method int getPage() Get the page within the paginated result
 * @method $this setPage($value) Set the page within the paginated result
 * @method int getRecordsPerPage() Get the number of records per page
 * @method $this setRecordsPerPage($value) Set the number of records per page
 */
class ReconcileByDate extends Request
{
    use DateAttributes;

    /**
     * The page within the paginated result
     *
     * default: 1
     *
     * @var int
     */
    protected $page;

    /**
     * Number of records per page
     *
     * default: 100
     *
     * @var int
     */
    protected $records_per_page;

    /**
     * Set the per-request configuration
     *
     * @return void
     */
    protected function initConfiguration()
    {
        $this->initXmlConfiguration();

        $this->setApiConfig('url', $this->buildRequestURL('wpf', 'wpf/reconcile/by_date', false));
    }

    /**
     * Set the required fields
     *
     * @return void
     */
    protected function setRequiredFields()
    {
        $requiredFields = [
            'start_date'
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

        if ($this->start_date && $this->end_date && $this->end_date < $this->start_date) {
            throw new ErrorParameter(
                'Invalid date range! Start Date should be smaller than End Date.'
            );
        }
    }

    /**
     * Create the request's Tree structure
     *
     * @return void
     */
    protected function populateStructure()
    {
        $treeStructure = [
            'wpf_reconcile' => [
                'start_date'       => $this->getStartDate(),
                'end_date'         => $this->getEndDate(),
                'page'             => $this->page,
                'records_per_page' => $this->records_per_page
            ]
        ];

        $this->treeStructure = CommonUtils::createArrayObject($treeStructure);
    }
}
