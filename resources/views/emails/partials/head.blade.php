<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script src="https://kit.fontawesome.com/a638482834.js" crossorigin="anonymous"></script>
    <style>
        body,
        body *:not(html):not(style):not(br):not(tr):not(code) {
            font-family: 'Helvetica', 'Arial', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            background-color: #fdf4ef;
            color: #424242;
        }

        #u_body {
            border-collapse: collapse;
            table-layout: fixed;
            border-spacing: 0;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
            vertical-align: top;
            min-width: 320px;
            margin: 0 auto;
            background-color: #fdf4ef;
            width: 100%;
        }

        #u_body td {
            word-break: break-word;
            border-collapse: collapse !important;
            vertical-align: top;
        }

        .u-row-container {
            padding: 0px;
            background-color: #d3d3d3;
        }

        .u-row {
            margin: 0 auto;
            min-width: 320px;
            max-width: 600px;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
            background-color: #d3d3d3;
        }

        .u-col {
            max-width: 320px;
            min-width: 600px;
            display: table-cell;
            vertical-align: top;
        }

        .cell-content {
            height: 100%;
            width: 100% !important;
        }

        .inner-content {
            box-sizing: border-box;
            height: 100%;
            padding: 0px;
            border-top: 0px solid transparent;
            border-left: 0px solid transparent;
            border-right: 0px solid transparent;
            border-bottom: 0px solid transparent;
        }

        .content-table {
            border-collapse: collapse;
            width: 100%;
        }

        .v-text-align {
            padding-right: 0px;
            padding-left: 0px;
        }

        .image {
            outline: none;
            text-decoration: none;
            -ms-interpolation-mode: bicubic;
            clear: both;
            display: inline-block !important;
            border: none;
            height: auto;
            float: none;
            width: 28%;
            max-width: 162.4px;
        }

        .u-row-container {
            padding: 0px;
            background-color: #d3d3d3;
        }

        .u-row {
            margin: 0 auto;
            min-width: 320px;
            max-width: 600px;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
            background-color: transparent;
            background-size: cover;
        }

        .u-col {
            max-width: 320px;
            min-width: 600px;
            display: table-cell;
            vertical-align: top;
        }

        .cell-content {
            height: 100%;
            width: 100% !important;
        }

        .inner-content {
            box-sizing: border-box;
            height: 100%;
            padding: 0px;
            border-top: 0px solid transparent;
            border-left: 0px solid transparent;
            border-right: 0px solid transparent;
            border-bottom: 0px solid transparent;
        }

        .content-table {
            font-family: 'Poppins', sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        .text-align {
            overflow-wrap: break-word;
            word-break: break-word;
            padding: 80px 10px 15px 30px;
            font-family: 'Poppins', sans-serif;
            align: center;
        }

        .button-cell {
            overflow-wrap: break-word;
            word-break: break-word;
            padding: 20px 30px 80px 10px;
            font-family: 'Poppins', sans-serif;
            align: left;
        }

        .v-button {
            box-sizing: border-box;
            display: inline-block;
            text-decoration: none;
            -webkit-text-size-adjust: none;
            text-align: center;
            color: #fff;
            background-color: #F36C2D;
            border-radius: 4px;
            width: auto;
            max-width: 100%;
            padding: 10px 20px;
            font-size: 14px;
        }

        .text-white {
            color: #fff;
        }

        .text-center {
            text-align: center;
        }

        .py-3 {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }

        .py-5 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
        }

        .py-6 {
            padding-top: 4rem !important;
            padding-bottom: 4rem !important;
        }

        .my-3 {
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
        }

        .my-4 {
            margin-top: 1.5rem !important;
            margin-bottom: 1.5rem !important;
        }

        .my-5 {
            margin-top: 3rem !important;
            margin-bottom: 3rem !important;
        }

        .my-6 {
            margin-top: 4rem !important;
            margin-bottom: 4rem !important;
        }

        .email-container {
            padding: 0px;
            background-color: #F36C2D;
        }

        .footer-row-container {
            margin: 0 auto;
            min-width: 320px;
            max-width: 600px;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
            background-color: transparent;
        }

        .footer-row {
            border-collapse: collapse;
            display: table;
            width: 100%;
            height: 100%;
            background-color: transparent;
        }

        .footer-col {
            max-width: 320px;
            min-width: 600px;
            display: table-cell;
            vertical-align: top;
        }

        .footer-content-wrapper {
            height: 100%;
            width: 100% !important;
        }

        .footer-inner-wrapper {
            box-sizing: border-box;
            height: 100%;
            padding: 0px;
            border-top: 0px solid transparent;
            border-left: 0px solid transparent;
            border-right: 0px solid transparent;
            border-bottom: 0px solid transparent;
        }

        .footer-content-table {
            font-family: 'Poppins', sans-serif;
            width: 100%;
        }

        .footer-content-cell {
            overflow-wrap: break-word;
            word-break: break-word;
            padding: 40px 10px 10px;
            font-family: 'Poppins', sans-serif;
        }

        .footer-social-links a {
            display: inline-block;
            text-align: center;
            color: white;
            padding-left: 1em;
            padding-right: 1em;
        }

        a {
            color: white;
            text-decoration: none !important;
        }

        .footer-text {
            font-size: 14px;
            color: #fff;
            line-height: 180%;
            text-align: center;
            word-wrap: break-word;
        }

        .footer-link {
            text-decoration: underline;
        }

        .text-orange {
            color: transparent !important;
        }

        .subtitle {
            font-size: 16px
        }

        .pb-6 {
            padding-bottom: 4rem !important;
        }

        .u-row-container {
            padding: 0px;
            background-color: #d3d3d3;
        }

        .u-row {
            margin: 0 auto;
            min-width: 320px;
            max-width: 600px;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
            background-color: #f9f9f9;
        }

        .py-3 {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .pb-6 {
            padding-bottom: 4rem;
        }

        #u_content_text_2 {
            font-family: 'Poppins', sans-serif;
        }

        .mx-0 {
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .mx-1 {
            margin-right: 0.25rem !important;
            margin-left: 0.25rem !important;
        }

        .mx-2 {
            margin-right: 0.5rem !important;
            margin-left: 0.5rem !important;
        }

        .mx-3 {
            margin-right: 1rem !important;
            margin-left: 1rem !important;
        }

        .mx-4 {
            margin-right: 1.5rem !important;
            margin-left: 1.5rem !important;
        }

        .mx-5 {
            margin-right: 3rem !important;
            margin-left: 3rem !important;
        }

        .mx-6 {
            margin-right: 4rem !important;
            margin-left: 4rem !important;
        }

        .mx-7 {
            margin-right: 6rem !important;
            margin-left: 6rem !important;
        }

        .mx-8 {
            margin-right: 8rem !important;
            margin-left: 8rem !important;
        }

        .mx-9 {
            margin-right: 10rem !important;
            margin-left: 10rem !important;
        }

        .mx-10 {
            margin-right: 12rem !important;
            margin-left: 12rem !important;
        }

        .mx-11 {
            margin-right: 14rem !important;
            margin-left: 14rem !important;
        }

        .mx-12 {
            margin-right: 16rem !important;
            margin-left: 16rem !important;
        }

        .table {
            border-collapse: collapse;
            vertical-align: center !important;
            height: 10px;
            caption-side: bottom;
            border-collapse: collapse;
            height: min-content;
            line-height: 1;
            margin-left: auto;
            margin-right: auto;
        }

        .table td,
        .table th {
            padding: 10px !important;
            border: 1px solid;
            height: 10px;
            border-color: #ebedf2 !important;
        }
    </style>
</head>
