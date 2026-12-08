<?php

namespace IWD\CheckoutConnector\Test\Unit\Helper;

use ErrorException;
use IWD\CheckoutConnector\Helper\Locale;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Request\Http;
use Magento\Store\Model\StoresConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LocaleTest extends TestCase
{
    /**
     * @dataProvider languageProvider
     */
    #[DataProvider('languageProvider')]
    public function testGetBrowserLocale(?string $header, ?string $expected): void
    {
        $request = $this->createMock(Http::class);
        $request->expects($this->once())->method('getServer')
            ->with('HTTP_ACCEPT_LANGUAGE')->willReturn($header);
        $storesConfig = $this->createMock(StoresConfig::class);
        $storesConfig->expects($header ? $this->once() : $this->never())
            ->method('getStoresConfigByPath')->with('general/locale/code')
            ->willReturn(['en_US']);
        $helper = new Locale($this->createStub(Context::class), $request, $storesConfig);

        set_error_handler(static function ($severity, $message, $file, $line) {
            throw new ErrorException($message, 0, $severity, $file, $line);
        }, E_DEPRECATED);
        try {
            $this->assertSame($expected, $helper->getBrowserLocale());
        } finally {
            restore_error_handler();
        }
    }

    public static function languageProvider(): array
    {
        return [
            'absent header' => [null, null],
            'empty header' => ['', null],
            'matching language' => ['en-US,en;q=0.9', 'en_US'],
            'unmatched language' => ['fr-FR,fr;q=0.9', null],
        ];
    }
}
