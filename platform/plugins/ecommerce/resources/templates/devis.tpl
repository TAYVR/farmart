<!DOCTYPE html>
<html{{ html_attributes|raw }}>
<head>
    <meta charset="utf-8">
    <title>{{ site_title }} - Devis #{{ devis.code }}</title>
    <style>
        @page {
            margin: 0;
            background-image: url('{{ background_image }}');
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }
        body {
            font-family: {{ settings.font_family }}, DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 30px;

            background-image: url('{{ background_image }}');
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }
        {{ settings.font_css|raw }}

        /* Background image */
        .background-watermark {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            opacity: 1;
            z-index: -1;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }

        .company-info {
            flex: 1;
        }

        .devis-info {
            flex: 1;
            text-align: right;
            color:#fff;
        }


        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }

        .customer-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item {
            margin-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: transparent;
        }

        th {
            background-color:rgba(248, 249, 250, 0.6);
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }

        td {
            border: 1px solid #dee2e6;
            background: transparent;
            padding: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals {
            width: 400px;
            margin-left: auto;
            margin-top: 20px;

        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;


        }

        .total-row.grand-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px solid #333;
            margin-top: 5px;
            padding-top: 10px;
        }



        .footer {
            font-size: 10px;
            color: #fff;
            position: fixed;
            bottom: 3px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }
        .table-date tr td,
        .table-date tr th {
            padding: 5px 15px;
            font-size: 12px;
        }

    </style>
</head>
<body{{ body_attributes|raw }}>


    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">

            </div>

            <div class="devis-info">
                <h2>DEVIS N° : {{ devis.code }}</h2>


            </div>
        </div>

        <!-- Customer Information -->
        <div class="section">


             <table style="width: 100%; margin-bottom: 10px; border:none;">
                <tr style="border:none;">
                    <td style="width: 16%; vertical-align: top; border:none;">

                    </td>
                    <td style="width: 42%; vertical-align: top; border:none;">
                        <table class="table-date">
                            <tr>
                                <td>Date</td>
                                <td style="text-align: center;">{{ devis.date }}</td>
                            </tr>
                            <tr>
                                <td>Client</td>
                                <td style="text-align: center; padding: 5px 0;">
                                    {{ customer.name }}
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 42%; text-align: right; vertical-align: top; border:none;">
                        <div
                            style="border:1px solid #000;border-radius: 5px; padding:20px 15px; display: inline-block; text-align: center; margin-right: 25px;">

                            {% if customer.company_name %}
                                <p style="margin: 0; padding: 0;">{{ customer.company_name ?? '---' }}</p>
                            {% endif %}

                            <br>

                            {% if customer.company_tax_code %}
                            <p style="margin: 0; padding: 0;">ICE : {{customer.company_tax_code}}</p>
                            {% endif %}

                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Products Table -->
        <div class="section">
            <h3 class="section-title">Détails des Produits</h3>
            <table>
                <thead>
                    <tr>

                        <th width="25%">Produit</th>
                        <th width="10%">Référence</th>
                        <th width="10%">Quantité</th>
                        <th width="15%">Prix Unitaire</th>
                        <th width="15%">Total</th>
                    </tr>
                </thead>
                <tbody>
                    {% for product in products %}
                    <tr>

                        <td>{{ product.name|slice(0, 50) }}...</td>
                        <td>{{ product.sku }}</td>
                        <td class="text-center">{{ product.quantity }}</td>
                        <td class="text-right">{{ product.unit_price|number_format(2, ',', ' ') }} DH</td>
                        <td class="text-right">{{ product.total_price|number_format(2, ',', ' ') }} DH</td>
                    </tr>
                    {% endfor %}
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right" ><strong>Total :</strong></td>
                        <td>
                            <strong>
                                {{ devis.total_montant|number_format(2, ',', ' ') }} DH
                            </strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>


        <!-- Footer -->
        <div class="footer">
            <p>{{ company_name }} • {{ company_address }} • Tél: {{ company_phone }} • Email: {{ company_email }}</p>

            <!-- <p>Devis généré le {{ "now"|date('d/m/Y à H:i') }}</p> -->
        </div>
    </div>
</body>
</html>