<template>
	<div>
		<v-skeleton-loader
				class="mx-auto"
				type="table-heading,table-thead,table-tbody"
				v-show="skeleton"
				z-index="1000"
		></v-skeleton-loader>
		<v-overlay
				:value="overlay"
				z-index="1000"
		>
			<v-progress-circular
					indeterminate
					:width="7"
					size="100"
			></v-progress-circular>
		</v-overlay>
		<v-data-table
				:headers="headers"
				:items="data"
				class="elevation-1"
				hide-default-footer
				v-show="!skeleton"
		>
			<template v-slot:item.title="{item}">
				<span v-html="item.title">
				</span>
			</template>
			<template v-slot:top>
				<v-toolbar flat color="white">
					<v-toolbar-title>О сайте</v-toolbar-title>
					<v-divider class="mx-4" inset vertical></v-divider>
					<v-dialog v-model="dialog" fullscreen eager>
						<template v-slot:activator="{ on }">
							<v-row>
								<v-col cols="2">
									<v-btn color="success" dark class="mb-2" v-on="on"
									>Добавить
									</v-btn
									>
								</v-col>
							</v-row>
						</template>
						<v-card>
							<v-toolbar
									class="headline" :class="[isSuccess ? 'success' : 'warning']"
							>
								<v-btn
										icon
										dark
										@click="closeDialog"
								>
									<v-icon>mdi-close</v-icon>
								</v-btn>
								<v-toolbar-title style="color: white">{{formTitle}}</v-toolbar-title>
								<v-spacer></v-spacer>
								<v-toolbar-items>
									<v-btn
											dark
											text
											@click="save"
									>
										Сохранить
									</v-btn>
								</v-toolbar-items>
							</v-toolbar>
							<v-card-text>
								<v-container fluid>
									<v-form ref="form"
									        v-model="valid"
									        lazy-validation
									        :class="[isSuccess ? 'addForm' : 'editForm']">
										<v-row>
											<v-col cols="12">
												<v-file-input
														v-show="false"
														accept="image/*"
														ref="simpleImage"
														label="Картинки"
														@change="uploadSimpleImage"
												></v-file-input>
											</v-col>
											<v-col cols="12" id="editor">
												<v-autocomplete
														v-model="editedItem.site_info_type_id"
														item-value="id"
														item-text="name"
														:items="types"
														label="Тип раздела"
														:rules="requiredList('Тип раздела')"
												></v-autocomplete>
												<editor-component
														:api-key="tinymceApiKey"
														:init='tinymceInit'
														v-model="editedItem.text"
														@onInit="editorLoad"
														v-if="editorActivated"
												/>
											</v-col>
										</v-row>
									</v-form>
								</v-container>
							</v-card-text>
						</v-card>
					</v-dialog>
				</v-toolbar>
			</template>
			<template v-slot:item.actions="{ item }">
				<v-icon color="warning" small class="mr-2" @click="editItem(item)"
				>mdi-pencil
				</v-icon
				>
				<v-icon color="error" small @click="showDeleteDialog(item)"
				>mdi-delete
				</v-icon
				>
			</template>
			<template v-slot:no-data>Нет данных !</template>
		</v-data-table>
		<v-row>
			<v-dialog
					justify="center"
					v-model="deleteDialog"
					persistent
					max-width="350"
			>
				<v-card>
					<v-card-title class="headline deleteDialogHead"
					>Вы действительно хотите удалить выбранную строку ?
					</v-card-title
					>
					<v-card-actions>
						<v-spacer></v-spacer>
						<v-btn color="error darken-1" text @click="deleteDialog = false"
						>Нет
						</v-btn
						>
						<v-btn color="success darken-1" text @click="deleteItem">Да</v-btn>
					</v-card-actions>
				</v-card>
			</v-dialog>
		</v-row>
		<v-snackbar
				v-model="snackbar.show"
				right
				top
				:color="snackbar.color"
				:timeout="snackbar.time"
		>
			{{ snackbar.text }}
			<template v-slot:action="{ attrs }">
				<v-icon @click="snackbar.show = false" color="white"
				>mdi-close-cir-outline
				</v-icon
				>
			</template>
		</v-snackbar>
	</div>
</template>

<script>
    import main from "../../mixins/main.js";
    import Editor from '@tinymce/tinymce-vue'
    import tinymce from "../../mixins/tinymce.js";
    import {isFileSizeMoreThanLimit, getFileSizeInKilobyte} from '../../services/fileService';

    export default {
        mixins: [main, tinymce],
        components: {
            'editor-component': Editor
        },
        data: () => ({
            editor: null,
            overlay: false,
            editorActivated: false,
            types:[],
            headers: [
                {text: "Действия", value: "actions", sortable: false, width: 20},
                {text: "Раздел сайта", value: "site_info_type.name", sortable: false}
            ],
            editedItem: {
                text: '',
                site_info_type_id: '',
                uploadedImages: []
            },
            defaultItem: {
                text: '',
                site_info_type_id: '',
                uploadedImages: []
            },
        }),
        created() {
            this.index();
            this.loadTypes();
            this.setSimpleImageUploadInput();
        },
        mounted() {
            this.activateEditor();
        },
        watch: {
            dialog(val) {
                if (!val) {
                    this.overlay = false;
                }
            }
        },
        methods: {
            index() {
                this.getData();
            },
            getData(){
                this.showOverlay();
                axios
                    .get('/api/v1/site-info')
                    .then((response) => {
                        this.data = response.data.siteInfo;
                        this.showTable();
                    })
                    .catch(function (error) {
                    });
            },
	        loadTypes(){
                axios
                    .get('/api/v1/site-info/types')
                    .then((response) => {
                        this.types = response.data.types;
                        this.showTable();
                    })
                    .catch(function (error) {
                    });
	        },
            showOverlay(){
                if(!this.skeleton){
                    this.overlay=true;
                }
            },
            showTable(){
                this.overlay = false;
                this.skeleton = false;
            },
            editorLoad($event, editor) {
                this.editor = editor;
            },
            store() {
                var validate = this.$refs.form.validate();
                if (validate) {
                    this.overlay = true;
                    axios.post('/api/v1/site-info', this.editedItem)
                        .then((response) => {
                            this.showSnack("success", "Данные успешно добавлены!");
                            this.data.unshift(response.data.siteInfo);
                            this.close();
                        })
                        .catch((error) => {
                            this.showSnack("error", error.response.data.msg);
                            this.overlay = false;
                        });
                }
            },
            update() {
                var validate = this.$refs.form.validate();
                if (validate) {
                    this.overlay = true;
                    axios
                        .put('/api/v1/site-info/' + this.editedItem.id, this.editedItem)
                        .then((response) => {
                            this.showSnack("success", "Данные успешно изменены!");
                            Object.assign(this.data[this.editedIndex], response.data.siteInfo);
                            this.close();
                        })
                        .catch((error) => {
                            this.showSnack("error", error.response.data.msg);
                            this.overlay = false;
                        });
                }
            },
            deleteItem() {
                axios
                    .delete('/api/v1/site-info/' + this.editedItem.id)
                    .then((response) => {
                        this.data.splice(this.editedIndex, 1);
                        this.showSnack("success", "Данные успешно удалены !");
                        this.close();
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            },
            uploadSimpleImage(image) {
                //Если был нажат крестик в форме загрузки картинки
                if(image===undefined){
                    return;
                }

                if (isFileSizeMoreThanLimit(image)) {
                    let fileSize = getFileSizeInKilobyte(image);
                    this.showSnack('error'
                        , 'Превышен лимит размера загружаемого файла, размер файла: ' + fileSize + ' КБ'
                        , 4000);
                    if(this.editedItem.cover===null){
                        this.$refs.simpleImage.reset();
                    }
                    return;
                }

                this.overlay = true;
                let formData = new FormData();
                formData.append('file', image);
                axios.post('/api/v1/news/image?_method=PUT', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then((response) => {
                    let allSizePath = response.data.allSizePath;
                    let image=allSizePath.large;
                    this.addToUploadedImages(allSizePath);
                    //Ищем обложку в теле новости
                    this.editor.execCommand('mceInsertContent', false, `</br>` +
                        `<img
                                src="` + image + `"
                                data-mce-src="` + image + `"
                        </img>`);
                    this.editedItem.text = this.editor.getContent();
                    this.overlay = false;
                })
                    .catch(function (error) {
                        console.log(error);
                    });
            },
            addToUploadedImages(allSizePath) {
                for (let i in allSizePath) {
                    let path = allSizePath[i];
                    this.editedItem.uploadedImages.push({'path': path});
                }
            },
            setSimpleImageUploadInput() {
                this.tinymceInit.setup= (editor)=>{
                    editor.ui.registry.addButton('customInsertButton', {
                        text: 'Загрузить картинку',
                        onAction:()=>{
                            this.$refs.simpleImage.$refs.input.click()
                        }
                    });
                }
            },
            closeDialog() {
                if (this.editedItem.uploadedImages.length !== 0) {
                    this.deleteUploadedImagesOfNotCreatedNews();
                }
                this.dialog = false;
            },
            deleteUploadedImagesOfNotCreatedNews() {
                axios.post('/api/v1/news/image?_method=DELETE', {
                    uploadedImages: this.editedItem.uploadedImages
                })
                    .then((response) => {
                        let path = response.data.path;
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            },
            activateEditor() {
                this.editorActivated = true;
            }
        }
    };
</script>

<style>
	[data-alloy-vertical-dir="toptobottom"]{
		position: relative !important;
		left: 0px !important;
		top: 0px !important;
		width: 100% !important;
	}
	
	.tox-editor-container{
		padding-top:0px !important;
	}
</style>