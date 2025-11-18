<div>
    <h1>Add Details For Send Email</h1>

    <form action="send-mail-form" method="post">
        @csrf
        <input type="text" name="to" placeholder="Enter email here"><br><br>
        <input type="text" name="subject" placeholder="Enter email subject here"><br><br>
        <textarea name="message" id="" placeholder="Enter messege here"></textarea><br><br>
        <button>submit</button>
    </form>
</div>
