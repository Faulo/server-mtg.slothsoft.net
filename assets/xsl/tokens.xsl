<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns="http://www.w3.org/1999/xhtml" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template match="/*">
        <xsl:variable name="tokens" select=".//tokens/token" />
        <html>
            <head>
                <title>Slothsoft's Magic: The Gathering Tokens</title>
                <meta name="viewport" content="width=device-width, initial-scale=1" />
            </head>
            <body>
                <main>
                    <a href="/">Card Search</a>
                    <h1>Slothsoft's Magic: The Gathering Tokens</h1>
                    <xsl:choose>
                        <xsl:when test="$tokens">
                            <ul class="token-gallery">
                                <xsl:for-each select="$tokens">
                                    <li>
                                        <a href="{@image}">
                                            <img src="{@image}" alt="Custom token {@number}" loading="lazy" />
                                        </a>
                                    </li>
                                </xsl:for-each>
                            </ul>
                        </xsl:when>
                        <xsl:otherwise>
                            <p>No custom token images are available.</p>
                        </xsl:otherwise>
                    </xsl:choose>
                </main>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
