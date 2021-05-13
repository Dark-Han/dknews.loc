export default {
    data: () => ({
        tinymceApiKey:'m963ohe7ztwr5xb9eha6efojiqzzf5nx1bdvt2xs28gbaz59',
        tinymceInit:{
            height: 700,
            menubar: false,
            language:'ru',
            toolbar_mode:'Wrap',
            plugins: [
                "advlist autolink lists link image charmap print preview anchor",
                "searchreplace visualblocks code fullscreen",
                "insertdatetime media table paste code help wordcount"
            ],
            toolbar:
                `
                undo redo |image|code| fontsizeselect | blockquote | bold italic strikethrough | 
                alignleft aligncenter alignright alignjustify | 
                bullist numlist outdent indent | removeformat |fullscreen|preview|
                link unlink
                `,
            toolbar_sticky: true,
            image_uploadtab: true,
            images_upload_base_path: '/some/basepath',
            image_description: false,
            image_dimensions: false,
            relative_urls: false,
            remove_script_host: false
        }
    })}
