<?php 
    include 'config/db.php';
    $pageTitle = 'Contact Us - SICIU';
    $newsletter = ($conq->query("SELECT value FROM setup WHERE action = 'newsletter'")->fetch_object())->value;
?>


<?php  include('includes/header.php'); ?>
    <style>
        .form-control {
            display: block;
            width: 100%;
            min-height: 120px;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            transition: 
                border-color 0.15s ease-in-out,
                box-shadow 0.15s ease-in-out;
            resize: vertical;
        }
        .form-input {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            transition: 
                border-color 0.15s ease-in-out,
                box-shadow 0.15s ease-in-out;
            resize: vertical;
        }
        .form-control::placeholder {
            color: #6c757d;
            opacity: 1;
        }
        .form-control:focus {
            color: #212529;
            background-color: #fff;
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,0.25);
        }
        .form-control:disabled, .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
            cursor: not-allowed;
        }
        /* textarea {
            font-family: Consolas, "Courier New", monospace;
            white-space: pre-wrap;
            tab-size: 8;
            word-break: break-word;
            overflow-wrap: anywhere;
        } */
    </style>
    <main>
        <div class="container">
            <input type="text" value="SICIU POLICIES" disabled class="form-input" 
            style="text-align: center; margin-top: 10px; background-color: #c3d9eeff; font-weight: 700;">

            <textarea control="form-control" style="height: 38rem; margin-top: 10px; font-size: 20px;" disabled><?= $newsletter ?></textarea>
        </div>
    </main>

    <script>
        
    </script>
<?php  include('includes/footer.php'); ?>