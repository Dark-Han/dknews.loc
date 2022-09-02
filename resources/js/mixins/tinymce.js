export default {
    data: () => ({
        tinymceApiKey:'m963ohe7ztwr5xb9eha6efojiqzzf5nx1bdvt2xs28gbaz59',
        tinymceInit:{
            height: 1500,
            menubar: false,
            language:'ru',
            toolbar_mode:'Wrap',
            file_picker_types: 'image',
            toolbar_location : "auto",
            plugins: [
                "advlist autolink lists link image charmap print preview anchor",
                "searchreplace visualblocks code fullscreen",
                "insertdatetime media table paste code help wordcount"
            ],
            formats: {
                // Changes the default format for h1 to have a class of heading
                blockquote: { block: 'blockquote', classes: 'quote' }
            },
            toolbar:
                `pastetext |
                simpleImageButton | previewButton |
                media|h2 h3|undo redo |code| fontsizeselect | blockquote | bold italic strikethrough | 
                alignleft aligncenter alignright alignjustify | 
                bullist numlist outdent indent | removeformat |fullscreen|preview|
                link unlink
                `,
            fontsize_formats:
                "8pt 9pt 10pt 11pt 12pt 13pt 14pt 16pt 18pt 20pt 22pt 24pt 26pt 28pt 36pt 48pt 72pt",
            content_style: "body {font-size: 13pt;}",
            toolbar_sticky: true,
            image_uploadtab: true,
            images_upload_base_path: '/some/basepath',
            image_description: false,
            image_dimensions: false,
            relative_urls: false,
            remove_script_host: false,
            default_link_target: '_blank'
        }
    })}
