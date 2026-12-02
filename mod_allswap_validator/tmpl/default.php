<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_allswap_validator
 * @copyright   Copyright (C) 2026 AllSwap Team. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
?>
<div class="mod-allswap-validator card p-3">
    <h4 class="mb-2"><?php echo Text::_('MOD_ALLSWAP_VALIDATOR_TITLE'); ?></h4>
    <p class="mb-2"><?php echo Text::_('MOD_ALLSWAP_VALIDATOR_INTRO'); ?></p>
    <div class="mb-2">
        <label for="allswap-chain-select" class="form-label"><?php echo Text::_('MOD_ALLSWAP_VALIDATOR_CHAIN'); ?></label>
        <select id="allswap-chain-select" class="form-select">
            <option value="evm" <?php echo $defaultChain === 'evm' ? 'selected' : ''; ?>>EVM (0x...)</option>
            <option value="btc" <?php echo $defaultChain === 'btc' ? 'selected' : ''; ?>>Bitcoin (BTC)</option>
            <option value="sol" <?php echo $defaultChain === 'sol' ? 'selected' : ''; ?>>Solana (SOL)</option>
            <option value="trx" <?php echo $defaultChain === 'trx' ? 'selected' : ''; ?>>TRON (TRX)</option>
            <option value="xrp" <?php echo $defaultChain === 'xrp' ? 'selected' : ''; ?>>XRP (Memo/Tag)</option>
            <option value="xlm" <?php echo $defaultChain === 'xlm' ? 'selected' : ''; ?>>Stellar (Memo)</option>
            <option value="ton" <?php echo $defaultChain === 'ton' ? 'selected' : ''; ?>>TON (Memo)</option>
        </select>
    </div>
    <p class="small text-muted mb-0">
        <a href="https://allswap.io/tools/address-validator" target="_blank" rel="noopener noreferrer">
            <?php echo Text::_('MOD_ALLSWAP_VALIDATOR_LINK_TEXT'); ?>
        </a>
    </p>
</div>
