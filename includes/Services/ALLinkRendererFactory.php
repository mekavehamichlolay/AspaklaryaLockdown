<?php

namespace MediaWiki\Extension\AspaklaryaLockDown\Services;

use MediaWiki\Cache\LinkCache;
use MediaWiki\Config\ServiceOptions;
use MediaWiki\HookContainer\HookContainer;
use MediaWiki\Linker\LinkRenderer;
use MediaWiki\Linker\LinkRendererFactory;
use MediaWiki\SpecialPage\SpecialPageFactory;
use MediaWiki\Title\TitleFormatter;
use MediaWiki\User\TempUser\TempUserConfig;
use MediaWiki\User\TempUser\TempUserDetailsLookup;
use MediaWiki\User\UserIdentityLookup;
use MediaWiki\User\UserNameUtils;
use MediaWiki\Utils\UrlUtils;

class ALLinkRendererFactory extends LinkRendererFactory {

	public function __construct(
		private TitleFormatter $titleFormatter,
		private LinkCache $linkCache,
		private SpecialPageFactory $specialPageFactory,
		private HookContainer $hookContainer,
		private TempUserConfig $tempUserConfig,
		private TempUserDetailsLookup $tempUserDetailsLookup,
		private UserIdentityLookup $userIdentityLookup,
		private UserNameUtils $userNameUtils,
		private UrlUtils $urlUtils,
		private ServiceOptions $options,
	) {
		parent::__construct( $titleFormatter, $linkCache, $specialPageFactory, $hookContainer, $tempUserConfig, $tempUserDetailsLookup, $userIdentityLookup, $userNameUtils, $urlUtils, $options );
	}

	/**
	 * @inheritDoc
	 */
	public function create( array $options = [ 'renderForComment' => false ] ) {
		return new ALLinkRenderer(
			$this->titleFormatter, $this->linkCache, $this->specialPageFactory,
			$this->hookContainer, $this->tempUserConfig,
			$this->tempUserDetailsLookup, $this->userIdentityLookup,
			$this->userNameUtils,
			$this->urlUtils,
			$this->options,
			$options['renderForComment'] ?? false,
		);
	}
}
