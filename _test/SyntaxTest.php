<?php

namespace dokuwiki\plugin\zohodesklink\test;

use DokuWikiTest;

/**
 * Tests for the ZD#1234 syntax
 *
 * @group plugin_zohodesklink
 * @group plugins
 */
class SyntaxTest extends DokuWikiTest
{
    protected $pluginsEnabled = ['zohodesklink'];

    public function setUp(): void
    {
        global $conf;
        parent::setUp();
        $conf['plugin']['zohodesklink']['zohodeskurl'] = 'https://desk.example.com/support/x/ShowHomePage.do#Cases/search/CurDep';
    }

    /**
     * @param string $text wiki text
     * @return string XHTML
     */
    protected function render($text): string
    {
        $info = [];
        return p_render('xhtml', p_get_instructions($text), $info);
    }

    public function testLink(): void
    {
        $html = $this->render('see ZD#1234 and zd#9876543210');

        $this->assertStringContainsString(
            '<a href="https://desk.example.com/support/x/ShowHomePage.do#Cases/search/CurDep/1234"'
            . ' target="_blank" rel="noopener noreferrer">',
            $html
        );
        $this->assertStringContainsString('/CurDep/9876543210"', $html);
        $this->assertStringContainsString('alt="Zoho Desk Ticket" /> 1234</a>', $html);
    }

    public function testNoLink(): void
    {
        $html = $this->render('zd#123 ZD#12345678901 Zd#1234');
        $this->assertStringNotContainsString('<a ', $html);
        $this->assertStringContainsString('ZD#12345678901', $html);
    }

    /**
     * Compatibility: links inside formatting and directly after other characters, like in former versions
     */
    public function testLinkInFormattingAndWords(): void
    {
        $html = $this->render('__ZD#1111__ **ZD#2222** abczd#3333');

        foreach (['1111', '2222', '3333'] as $ticket) {
            $this->assertStringContainsString('/CurDep/' . $ticket . '"', $html);
        }
    }

    public function testUrlIsEscaped(): void
    {
        global $conf;
        $conf['plugin']['zohodesklink']['zohodeskurl'] = 'https://desk.example.com/"onmouseover="alert(1)';

        $html = $this->render('ZD#1234');
        $this->assertStringNotContainsString('"onmouseover="', $html);
        $this->assertStringContainsString('&quot;onmouseover=&quot;', $html);
    }

    public function testOldInstructionFormat(): void
    {
        $plugin = plugin_load('syntax', 'zohodesklink');
        $renderer = new \Doku_Renderer_xhtml();

        $this->assertTrue($plugin->render('xhtml', $renderer, ['ZD#4711', DOKU_LEXER_SPECIAL]));
        $this->assertStringContainsString('/CurDep/4711"', $renderer->doc);
        $this->assertFalse($plugin->render('xhtml', $renderer, ['ZD#47x1', DOKU_LEXER_SPECIAL]));
        $this->assertFalse($plugin->render('xhtml', $renderer, []));
    }

    public function testOtherFormats(): void
    {
        // other formats (e.g. ODT export) get the plain number via cdata()
        $plugin = plugin_load('syntax', 'zohodesklink');
        $renderer = new \Doku_Renderer_xhtml();

        $this->assertTrue($plugin->render('odt', $renderer, ['ticket' => '1234']));
        $this->assertSame('1234', $renderer->doc);
    }

    public function testToolbarButton(): void
    {
        $action = plugin_load('action', 'zohodesklink');
        $data = [];
        $event = new \dokuwiki\Extension\Event('TOOLBAR_DEFINE', $data);
        $action->insertButton($event, null);

        $this->assertSame('zd#', $data[0]['open']);
        $this->assertSame('../../plugins/zohodesklink/images/zd.gif', $data[0]['icon']);
    }
}
