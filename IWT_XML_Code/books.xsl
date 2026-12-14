<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:output method="html" encoding="UTF-8" indent="yes" />

  <xsl:template match="/">
    <html>
      <head>
        <title>Book Catalog</title>
        <style>
          body { 
            <!-- font-family: Arial, sans-serif;  -->
            <!-- margin: 80px;  -->
          }

          table { 
            border-collapse: collapse; 
            width: 100%; 
          }

          th, td { 
            border: 1px solid #ccc; 
            padding: 8px; 
            text-align: left; 
          }

          th { 
            background-color: #2c3e50; 
            color: white; 
          }

          tr:nth-child(even) { 
            background-color: yellow; 
          }
        </style>
      </head>
      <body>
        <h2>Book Catalog (Sorted by Price)</h2>
        <table>
          <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Price</th>
            <th>Publish Date</th>
            <th>Description</th>
          </tr>

          <xsl:for-each select="catalog/book">
            <xsl:sort select="price" data-type="number" order="ascending" />
            <tr>
              <td>
                <xsl:value-of select="bookname" />
              </td>
              <td>
                <xsl:value-of select="author" />
              </td>
              <td>
                <xsl:value-of select="genre" />
              </td>
              <td>$<xsl:value-of select="format-number(price, '0.00')" /></td>
              <td>
                <xsl:value-of select="publish_date" />
              </td>
              <td>
                <xsl:value-of select="description" />
              </td>
            </tr>
          </xsl:for-each>
        </table>
      </body>
    </html>
  </xsl:template>

</xsl:stylesheet>