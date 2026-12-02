<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_allswap_validator
 * @copyright   Copyright (C) 2026 AllSwap Team. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

$defaultChain = htmlspecialchars((string) $params->get('default_chain', 'evm'), ENT_QUOTES, 'UTF-8');

require ModuleHelper::getLayoutPath('mod_allswap_validator', $params->get('layout', 'default'));
