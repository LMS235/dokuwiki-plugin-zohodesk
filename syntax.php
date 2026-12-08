<?php

/**
 * DokuWiki Plugin zohodesklink (Syntax Component)
 *
 * Converts ZD#1234 or zd#1234 into a link to the Zoho Desk ticket.
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  Florian Lamml <info@florian-lamml.de>
 */

use dokuwiki\Extension\SyntaxPlugin;

class syntax_plugin_zohodesklink extends SyntaxPlugin
{
    /** @inheritdoc */
    public function getType()
    {
        return 'substition';
    }

    /** @inheritdoc */
    public function getPType()
    {
        return 'normal';
    }

    /** @inheritdoc */
    public function getSort()
    {
        return 256;
    }

    /**
     * Matches ZD# or zd# followed by 4 - 10 digits, not inside a word (longer numbers are not linked)
     *
     * @inheritdoc
     */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern(
            '(?<![A-Za-z0-9_])(?:ZD|zd)#[0-9]{4,10}(?![0-9])',
            $mode,
            'plugin_zohodesklink'
        );
    }

    /**
     * Extract the ticket number once at parse time, the result is cached with the instructions
     *
     * @inheritdoc
     */
    public function handle($match, $state, $pos, Doku_Handler $handler)
    {
        return ['ticket' => substr($match, 3)];
    }

    /** @inheritdoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        $ticket = $this->getTicketNumber($data);
        if ($ticket === '') return false;

        if ($format === 'xhtml') {
            $url = rtrim((string)$this->getConf('zohodeskurl'), '/') . '/' . $ticket;

            $renderer->doc .= '<a href="' . hsc($url) . '" target="_blank" rel="noopener noreferrer">'
                . '<img src="' . DOKU_BASE . 'lib/plugins/zohodesklink/images/zd.gif"'
                . ' width="16" height="16" alt="' . hsc(trim($this->getLang('url_alt'))) . '" /> '
                . $ticket . '</a>';
            return true;
        }

        // all other formats (ODT export, metadata, ...) get the plain ticket number
        $renderer->cdata($ticket);
        return true;
    }

    /**
     * Get the ticket number from the handler data
     *
     * Also accepts the data format of older plugin versions ([match, state]),
     * which may still be present in the instruction cache after an update.
     *
     * @param mixed $data handler data
     * @return string ticket number (digits only) or empty string
     */
    protected function getTicketNumber($data)
    {
        if (isset($data['ticket'])) {
            $ticket = (string)$data['ticket'];
        } elseif (isset($data[0])) {
            $ticket = substr((string)$data[0], 3);
        } else {
            return '';
        }

        return ctype_digit($ticket) ? $ticket : '';
    }
}
