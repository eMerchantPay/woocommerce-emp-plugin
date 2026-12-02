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

/**
 * Web-Payment-Form Reconcile by unique_id, arn or transaction_id
 *
 * @package    Genesis
 * @subpackage Request
 *
 * @method string getUniqueId() Get the unique id of an existing WPF transaction
 * @method $this setUniqueId($value) Set the unique id of an existing WPF transaction
 * @method string getArn() Get the Acquirer's Reference Number
 * @method $this setArn($value) Set the Acquirer's Reference Number
 * @method string getTransactionId() Get the merchant transaction id
 * @method $this setTransactionId($value) Set the merchant transaction id
 */
class Reconcile extends \Genesis\Api\Request
{
    /**
     * Unique id of an existing WPF transaction
     *
     * @var string
     */
    protected $unique_id;

    /**
     * Acquirer's Reference Number
     *
     * @var string
     */
    protected $arn;

    /**
     * Merchant transaction id of an existing WPF transaction
     *
     * @var string
     */
    protected $transaction_id;

    /**
     * Set the per-request configuration
     *
     * @return void
     */
    protected function initConfiguration()
    {
        $this->initXmlConfiguration();

        $this->setApiConfig('url', $this->buildRequestURL('wpf', 'wpf/reconcile', false));
    }

    /**
     * Set the required fields
     *
     * @return void
     */
    protected function setRequiredFields()
    {
        $requiredFieldsGroups = [
            'id' => ['unique_id', 'arn', 'transaction_id']
        ];

        $this->requiredFieldsGroups = \Genesis\Utils\Common::createArrayObject($requiredFieldsGroups);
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
                'unique_id'      => $this->unique_id,
                'arn'            => $this->arn,
                'transaction_id' => $this->transaction_id
            ]
        ];

        $this->treeStructure = \Genesis\Utils\Common::createArrayObject($treeStructure);
    }
}
