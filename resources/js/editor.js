import tinymce from "tinymce/tinymce";
import "tinymce/themes/silver";
import "tinymce/icons/default";
import "tinymce/models/dom";
import "tinymce/plugins/advlist";
import "tinymce/plugins/autolink";
import "tinymce/plugins/lists";
import "tinymce/plugins/link";
import "tinymce/plugins/image";
import "tinymce/plugins/charmap";
import "tinymce/plugins/anchor";
import "tinymce/plugins/searchreplace";
import "tinymce/plugins/visualblocks";
import "tinymce/plugins/code";
import "tinymce/plugins/fullscreen";
import "tinymce/plugins/insertdatetime";
import "tinymce/plugins/media";
import "tinymce/plugins/table";
import "tinymce/plugins/wordcount";
import "tinymce/skins/ui/oxide/skin.min.css";

function init() {
  if (!document.querySelector("textarea.richtext")) return;

  tinymce.init({
    selector: "textarea.richtext",
    license_key: "gpl",
    menubar: false,
    height: 480,
    max_height: 700,
    branding: false,
    relative_urls: false,
    remove_script_host: false,
    plugins:
      "advlist autolink lists link image charmap anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount",
    toolbar:
      "undo redo | blocks | bold italic underline strikethrough | bullist numlist blockquote hr | link image media table charmap | searchreplace removeformat code visualblocks fullscreen",
    blocks: "Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Preformatted=pre",
    content_css: false,
    skin: false,
    content_style:
      "body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 15px; line-height: 1.75; color: #171717; padding: 8px 14px; } img { max-width: 100%; height: auto; border-radius: 12px; } blockquote { border-left: 3px solid #d4d4d4; margin: 12px 0; padding: 4px 16px; color: #525252; }",
  });

  document.querySelectorAll("form").forEach(function (form) {
    form.addEventListener("formdata", function () {
      window.tinymce.triggerSave();
    });
  });
}

init();
