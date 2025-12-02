<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
    <link rel="stylesheet" href="<?php echo e(asset('css/TermsOfService.blade.css')); ?>">
    <title>Terms of Service</title>
</head>
<body>
     <div class="container" role="main" aria-label="Terms of Service">
    <img src="https://storage.googleapis.com/a1aa/image/bea163c7-93ef-4594-e9b7-68b2ec63bdda.jpg" alt="Icon of a document with lines representing text, colored in dark blue" class="icon" />
        <h1>TERMS OF SERVICE</h1>
        <p>As a primary is provided only for convenience. Please review the Terms of Service below in their entirety for important information and legal disclaimers that apply to your use of the Platform for the sharing and viewing of content for mobile devices and personal computers.</p>
        <h2>YOUR POSTINGS OF USER CONTENT</h2>
        <p>“User Content” means content that users have created and posted to the Platform for other users to view and comment on, including both private comics and any comments that you or other users may post in online comics or other user content.</p>
        <p>You represent and warrant that you own the User Content you post to the Platform or that you have the legal right to post the User Content. You are solely responsible for your own content. You agree that neither (i) we, nor (ii) any third party, will be liable for any User Content. Upon upload you have no liability to us with respect to the accuracy of any other user.</p>
        <p>Lorem ipsum does not receive any copyright interest or license in your User Content.</p>
        <div class="btn-group">
            <form method="POST" action="<?php echo e(route('terms.accept')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit">Accept Terms</button>
            </form>


            <button class="btn-decline" type="button" onclick="window.location.href='<?php echo e(route('welcome')); ?>'">BACK</button>
        </div>

    </div>
</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/Terms.blade.php ENDPATH**/ ?>