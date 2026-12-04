<?php
declare(strict_types = 1);

namespace Slothsoft\Server\MTG;

use DOMDocument;
use DOMElement;
use Slothsoft\Core\IO\Writable\Delegates\DOMWriterFromElementDelegate;
use Slothsoft\Core\ServerEnvironment;
use Slothsoft\Farah\FarahUrl\FarahUrlArguments;
use Slothsoft\Farah\Module\Asset\AssetInterface;
use Slothsoft\Farah\Module\Asset\ExecutableBuilderStrategy\ExecutableBuilderStrategyInterface;
use Slothsoft\Farah\Module\Executable\ExecutableStrategies;
use Slothsoft\Farah\Module\Executable\ResultBuilderStrategy\DOMWriterResultBuilder;

final class TokenListExecutable implements ExecutableBuilderStrategyInterface {
    
    public function buildExecutableStrategies(AssetInterface $context, FarahUrlArguments $args): ExecutableStrategies {
        $writer = new DOMWriterFromElementDelegate(static function (DOMDocument $document): DOMElement {
            $tokens = $document->createElement('tokens');
            $directory = ServerEnvironment::getDataDirectory() . '/images/set-custom-misc';
            foreach (glob($directory . '/custom-misc-[0-9][0-9][0-9].png') ?: [] as $path) {
                if (! is_file($path)) {
                    continue;
                }
                $index = (int) substr(basename($path), -7, 3);
                $token = $document->createElement('token');
                $token->setAttribute('number', (string) ($index + 1));
                $token->setAttribute('image', '/slothsoft@mtg/image-card?expansion_abbr=custom-misc&expansion_index=' . $index);
                $tokens->appendChild($token);
            }
            return $tokens;
        });
        return new ExecutableStrategies(new DOMWriterResultBuilder($writer, 'tokens.xml'));
    }
}
