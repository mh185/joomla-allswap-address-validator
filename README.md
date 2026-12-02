# AllSwap Multichain Address & Memo Validator for Joomla

`mod_allswap_validator` is a free, open-source GPLv2+ Joomla 4, Joomla 5, and Joomla 6 site module maintained by **AllSwap Security Labs** (`https://allswap.io/`). It adds a pre-flight cryptocurrency address, checksum, and memo/destination tag validator directly to any Joomla module position so Web3 portals, crypto payment storefronts, community hubs, and documentation sites can help users verify recipient addresses before broadcasting on-chain transfers.

## Why Pre-Flight Address & Memo Validation Matters

Cross-chain transfers fail permanently when users paste an address with a typo, confuse EVM checksum casing, or omit a mandatory destination tag or memo on networks such as XRP Ledger, Stellar (XLM), TON, Cosmos Hub, Osmosis, EOS, or Algorand. By performing structural and checksum checks before a user initiates a transaction, `mod_allswap_validator` reduces irreversible user errors across 46+ blockchain ecosystems.

## Key Features

- **Zero External Runtime Calls**: All format, length, prefix, Base58, Bech32, EIP-55, and SS58 validations execute locally inside your Joomla PHP environment with zero third-party API tracking.
- **46+ Blockchain Networks**: Supports Bitcoin (P2PKH, P2SH, Bech32/Bech32m), Ethereum & EVM chains (EIP-55), Solana, TRON, XRP (Classic & X-Address), Stellar, Cardano (Shelley/Byron), Polkadot/Substrate (SS58), TON, Sui, Aptos, Near, Cosmos, Litecoin, Dogecoin, Monero, Algorand, Tezos, Hedera, and more.
- **Memo / Destination Tag Guidance**: Warns administrators and visitors whenever a selected network commonly requires a Memo, Tag, or Payment ID on centralized exchange deposits.
- **Joomla 4, 5 & 6 Ready**: Built using modern Joomla WebAssetManager, clean module structure, language files (`en-GB`), and a built-in Joomla update server manifest (`updates.xml`).
- **GPLv2+ Open Source**: Clean, auditable PHP source code licensed under the GNU General Public License v2 or later.

## Installation

1. Download the latest `mod_allswap_validator.zip` package from the [GitHub Releases](https://github.com/mh185/joomla-allswap-address-validator/releases) page.
2. Log in to your Joomla Administrator backend and navigate to **System -> Install -> Extensions**.
3. Upload `mod_allswap_validator.zip` via the Upload Package File tab.
4. Go to **Content -> Site Modules**, publish **AllSwap Multichain Address Validator**, and assign it to a template position.

## Related AllSwap Open-Source Resources

- **AllSwap Official Website**: https://allswap.io/
- **Online 46-Chain Address & Memo Validator Tool**: https://allswap.io/tools/address-validator
- **Core Multichain Validator Repository**: https://github.com/mh185/multichain-memo-address-validator
- **Yii2 Extension**: https://www.yiiframework.com/extension/yii2-allswap-address-validator
- **AllSwap on X (Twitter)**: https://x.com/allswapio

## License

Licensed under the GNU General Public License v2.0 or later (`GPL-2.0-or-later`). See [LICENSE](LICENSE) for details.
