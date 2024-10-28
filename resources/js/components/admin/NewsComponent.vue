<template>
    <div>
        <v-skeleton-loader
            class="mx-auto"
            type="table-heading,table-thead,table-tbody"
            v-show="skeleton"
            z-index="1000"
        ></v-skeleton-loader>
        <v-overlay :value="overlay" z-index="1000">
            <v-progress-circular
                indeterminate
                :width="7"
                size="100"
            ></v-progress-circular>
        </v-overlay>
        <v-data-table
            :headers="headers"
            :items="data"
            :items-per-page="data.length"
            class="elevation-1"
            hide-default-footer
            v-show="!skeleton"
        >
            <template v-slot:item.title="{ item }">
                <span v-html="item.title"> </span>
            </template>
            <template v-slot:top>
                <v-toolbar flat color="white">
                    <v-toolbar-title>Новости</v-toolbar-title>
                    <v-divider class="mx-4" inset vertical></v-divider>
                    <v-dialog v-model="dialog" fullscreen eager>
                        <template v-slot:activator="{ on }">
                            <v-row>
                                <v-col cols="2">
                                    <v-btn color="success" dark class="mb-2" v-on="on"
                                    >Добавить
                                    </v-btn>
                                </v-col>
                                <v-col cols="5">
                                    <v-text-field
                                        v-model="searched"
                                        append-icon="mdi-magnify"
                                        label="Поиск"
                                        single-line
                                        hide-details
                                        class="searchInput"
                                        v-on:keyup.enter="searchByText"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="5">
                                    <v-pagination
                                        v-model="pagination.current"
                                        :length="pagination.total"
                                        total-visible="7"
                                        @input="index"
                                    ></v-pagination>
                                </v-col>
                            </v-row>
                        </template>
                        <v-card>
                            <v-toolbar
                                class="headline"
                                :class="[isSuccess ? 'success' : 'warning']"
                            >
                                <v-btn icon dark @click="closeDialog">
                                    <v-icon>mdi-close</v-icon>
                                </v-btn>
                                <v-toolbar-title style="color: white;">{{
                                        formTitle
                                    }}
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                                <v-toolbar-items>
                                    <v-btn dark text @click="save">
                                        Сохранить
                                    </v-btn>
                                </v-toolbar-items>
                            </v-toolbar>
                            <v-card-text>
                                <v-container fluid>
                                    <v-form
                                        ref="form"
                                        v-model="valid"
                                        lazy-validation
                                        :class="[isSuccess ? 'addForm' : 'editForm']"
                                    >
                                        <v-row>
                                            <v-col cols="12">
                                                <v-text-field
                                                    label="Название"
                                                    :rules="requiredText('Название')"
                                                    v-model="editedItem.title"
                                                ></v-text-field>
                                                <v-autocomplete
                                                    v-model="editedItem.category_id"
                                                    item-value="id"
                                                    item-text="name_ru"
                                                    :items="categories"
                                                    label="Категория"
                                                    :rules="requiredList('Категория')"
                                                ></v-autocomplete>
                                                <v-autocomplete
                                                    v-model="editedItem.author_id"
                                                    item-value="id"
                                                    item-text="full_name"
                                                    :items="authors"
                                                    label="Автор"
                                                ></v-autocomplete>
                                                <v-autocomplete
                                                    v-model="editedItem.language_id"
                                                    item-value="id"
                                                    item-text="name"
                                                    :items="languages"
                                                    label="Тип языка"
                                                    :rules="requiredList('Тип языка')"
                                                ></v-autocomplete>

                                                <v-file-input
                                                    v-show="false"
                                                    id="simpleImage"
                                                    accept="image/*"
                                                    ref="simpleImage"
                                                    label="Картинки"
                                                    @change="uploadSimpleImage"
                                                ></v-file-input>

                                                <v-file-input
                                                    v-if="editedIndex === -1"
                                                    id="newsCover"
                                                    accept="image/*"
                                                    ref="newsCover"
                                                    label="Обложка"
                                                    @change="coverUploadhandler"
                                                    :rules="editedItem.cover===null?requiredImage('Обложка'):[]"
                                                    :placeholder="newsCoverLabel"
                                                ></v-file-input>
                                                <v-file-input
                                                    v-else
                                                    id="newsCover"
                                                    accept="image/*"
                                                    ref="newsCover"
                                                    label="Обложка"
                                                    @change="coverUploadhandler"
                                                    :placeholder="newsCoverLabel"
                                                ></v-file-input>

                                                <v-row>
                                                    <v-col cols="6">
                                                        <v-text-field
                                                            label="Подпись к обложке"
                                                            v-model="editedItem.cover_signature"
                                                            :rules="editedItem.cover_signature_required?requiredText('Подпись к фото'):[]"
                                                        ></v-text-field>
                                                    </v-col>
                                                    <v-col cols="2">
                                                        <v-switch
                                                            v-model="editedItem.cover_signature_required"
                                                            inset
                                                            label="С подписью к обложке"
                                                        ></v-switch>
                                                    </v-col>
                                                </v-row>

                                                <v-combobox
                                                    v-model="editedItem.tags"
                                                    label="Теги"
                                                    multiple
                                                    small-chips
                                                    hide-selected
                                                    clearable
                                                    tags
                                                ></v-combobox>

                                                <p class="radioBtnTitle primary--text">Расположение</p>
                                                <v-radio-group v-model="editedItem.disposition_id">
                                                    <v-row>
                                                        <v-col
                                                            v-for="(disposition, i) in dispositions"
                                                            :key="i"
                                                        >
                                                            <v-radio
                                                                :label="disposition.name"
                                                                color="success"
                                                                hide-details
                                                                class="checkboxBtn"
                                                                :value="disposition.id"
                                                            ></v-radio>
                                                        </v-col>
                                                    </v-row>
                                                </v-radio-group>

                                                <div v-show="showLimitList">
                                                    <p class="radioBtnTitle primary--text">
                                                        Тип лимита
                                                    </p>
                                                    <v-radio-group v-model="editedItem.limit_id">
                                                        <v-row>
                                                            <v-col v-for="(limit, i) in limits" :key="i">
                                                                <v-radio
                                                                    :label="limit.name"
                                                                    color="success"
                                                                    hide-details
                                                                    class="checkboxBtn"
                                                                    :value="limit.id"
                                                                ></v-radio>
                                                            </v-col>
                                                        </v-row>
                                                    </v-radio-group>
                                                </div>
                                                <v-text-field
                                                    v-show="showLimit"
                                                    v-model="editedItem.must_seen"
                                                    label="Лимит"
                                                    type="number"
                                                    min="0"
                                                ></v-text-field>
                                                <timestamp-component
                                                    :currentDate="editedItem.timestampSt"
                                                    :editedIndex="editedIndex"
                                                    type="date_st"
                                                    @onSetTimestamp="
                              setTimestamp('timestampSt', $event)
                            "
                                                    v-if="dialog"
                                                ></timestamp-component>

                                                <timestamp-component
                                                    v-show="showDateEn"
                                                    :currentDate="editedItem.timestampEn"
                                                    :editedIndex="editedIndex"
                                                    type="date_en"
                                                    @onSetTimestamp="
                              setTimestamp('timestampEn', $event)
                            "
                                                    v-if="dialog"
                                                ></timestamp-component>
                                            </v-col>
                                            <v-col cols="12" id="editor">
                                                <editor-component
                                                    :api-key="tinymceApiKey"
                                                    :init="tinymceInit"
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
                </v-icon>
                <v-icon color="error" small @click="showDeleteDialog(item)"
                >mdi-delete
                </v-icon>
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
                    </v-card-title>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="error darken-1" text @click="deleteDialog = false"
                        >Нет
                        </v-btn>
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
                </v-icon>
            </template>
        </v-snackbar>
    </div>
</template>

<script>
import main from "../../mixins/main.js";
import Editor from "@tinymce/tinymce-vue";
import tinymce from "../../mixins/tinymce.js";
import Timestamp from "../formInputs/TimestampComponent";
import {
    isFileSizeMoreThanLimit,
    getFileSizeInKilobyte,
} from "../../services/fileService";
import {getLngFromCategoryId} from "../../services/languageFromCategory";

export default {
    mixins: [main, tinymce],
    components: {
        "editor-component": Editor,
        "timestamp-component": Timestamp,
    },
    data: () => ({
        editor: null,
        overlay: false,
        editorActivated: false,
        showLimit: false,
        showLimitList: false,
        showDateEn: true,
        categories: [],
        dispositions: [],
        authors: [],
        limits: [],
        languages: [],
        previewId: 0,
        headers: [
            {text: "Действия", value: "actions", sortable: false, width: 20},
            {text: "Заголовок", value: "title", sortable: false},
            {text: "Автор", value: "author.full_name", sortable: false},
            {text: "Категория", value: "category.name_ru", sortable: false},
            {text: "Теги", value: "tags", sortable: false},
            {text: "Расположение", value: "disposition.name", sortable: false},
            {text: "Тип лимита", value: "limit.name", sortable: false},
            {text: "На вечно", value: "foreverStr", sortable: false},
            {text: "Дата начала", value: "date_st_str", sortable: false},
            {text: "Дата конца", value: "date_en_str", sortable: false},
            {text: "Просмотрено", value: "seen", sortable: false},
            {text: "Лимит", value: "must_seen", sortable: false},
        ],
        coverUrl: "",
        pagination: {
            current: 1,
            total: 0,
        },
        newsCoverLabel: "",
        searched: "",
        editedItem: {
            title: "",
            category_id: null,
            language_id: "ru",
            text: "",
            cover_signature: "",
            disposition_id: 1,
            timestampSt: null,
            timestampEn: null,
            seen: 0,
            must_seen: 0,
            limit_id: 1,
            limit: 0,
            cover: null,
            uploadedImages: [],
            cover_signature_required: true,
            author_id: null,
            tags: [],
        },
        defaultItem: {
            title: "",
            category_id: null,
            language_id: "ru",
            text: "",
            cover_signature: "",
            disposition_id: 1,
            timestampSt: null,
            timestampEn: null,
            seen: 0,
            must_seen: 0,
            limit_id: 1,
            limit: 0,
            cover: null,
            uploadedImages: [],
            cover_signature_required: true,
            author_id: null,
            tags: [],
        },
    }),
    created() {
        this.index();
        this.getCategories();
        this.getDispositions();
        this.getLimits();
        this.getLanguages();
        this.setTinymceCustomButtons();
        this.getAuthors();
    },
    mounted() {
        this.activateEditor();
    },
    watch: {
        "editedItem.date_st": function (val) {
            this.dateStFormatted = this.formatDate(val);
        },
        "editedItem.date_en": function (val) {
            this.dateEnFormatted = this.formatDate(val);
        },
        "editedItem.disposition_id": function (val) {
            if (val === 1) {
                this.showLimit = false;
                this.showLimitList = false;
                this.showDateEn = true;
            } else {
                this.showLimitList = true;
            }
        },
        "editedItem.limit_id": function (val) {
            if (val === 2) {
                this.showDateEn = false;
            } else {
                this.showDateEn = true;
            }
            if (val === 1) {
                this.showLimit = false;
            } else {
                this.showLimit = true;
            }
        },
        "editedItem.category_id": function (val) {
            let lng = getLngFromCategoryId(val);
            this.editedItem.language_id = lng;
            this.$refs.newsCover.reset();
        },
        dialog(val) {
            if (!val) {
                this.$refs.newsCover.reset();
                this.overlay = false;
                this.previewId = 0;
                this.newsCoverLabel = ''
            }
        },
    },
    methods: {
        index() {
            this.getData();
        },
        searchByText() {
            this.pagination.current = 1;
            this.getData();
        },
        getData() {
            this.showOverlay();
            axios
                .get("/api/v1/news", {
                    params: {
                        page: this.pagination.current,
                        searched: this.searched,
                    },
                })
                .then((response) => {
                    this.data = response.data.data;
                    this.pagination.current = response.data.meta.current_page;
                    this.pagination.total = response.data.meta.last_page;
                    this.showTable();
                })
                .catch(function (error) {
                });
        },
        showOverlay() {
            if (!this.skeleton) {
                this.overlay = true;
            }
        },
        showTable() {
            this.overlay = false;
            this.skeleton = false;
        },
        getCategories() {
            axios
                .get("/api/v1/news/categories-list")
                .then((response) => {
                    this.categories = response.data.data;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        getAuthors() {
            axios
                .get("/api/v1/authors")
                .then((response) => {
                    let authors = response.data.authors
                    authors.unshift({id: null, full_name: 'Не выбран'})
                    this.authors = authors;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        getDispositions() {
            axios
                .get("/api/v1/dispositions")
                .then((response) => {
                    this.dispositions = response.data.dispositions;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        getLimits() {
            axios
                .get("/api/v1/limits")
                .then((response) => {
                    this.limits = response.data.limits;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        getLanguages() {
            axios
                .get("/api/v1/languages")
                .then((response) => {
                    this.languages = response.data;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        editorLoad($event, editor) {
            this.editor = editor;
        },
        store() {
            var validate = this.$refs.form.validate();
            if (validate) {
                this.overlay = true;
                axios
                    .post("/api/v1/news", this.editedItem)
                    .then((response) => {
                        this.showSnack("success", "Данные успешно добавлены!");
                        this.data.unshift(response.data.data);
                        this.close();
                    })
                    .catch((error) => {
                        this.showSnack(
                            "error",
                            "Ошибка сервера,обратитесь администратору!"
                        );
                        this.overlay = false;
                        console.log(error);
                    });
            }
        },
        getFormDataFrom(data) {
            var formData = new FormData();
            for (var i in data) {
                formData.append(i, data[i]);
            }
            return formData;
        },
        update() {
            var validate = this.$refs.form.validate();
            if (validate) {
                this.overlay = true;
                axios
                    .put("/api/v1/news/" + this.editedItem.id, this.editedItem)
                    .then((response) => {
                        this.showSnack("success", "Данные успешно изменены!");
                        Object.assign(this.data[this.editedIndex], response.data.data);
                        this.close();
                    })
                    .catch((error) => {
                        this.showSnack(
                            "error",
                            "Ошибка сервера,обратитесь администратору!"
                        );
                        this.overlay = false;
                    });
            }
        },
        deleteItem() {
            axios
                .delete("/api/v1/news/" + this.editedItem.id)
                .then((response) => {
                    this.data.splice(this.editedIndex, 1);
                    this.showSnack("success", "Данные успешно удалены !");
                    this.close();
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        editItem(item) {
            this.newsCoverLabel = 'Заменить обложку'
            this.editedIndex = this.data.indexOf(item);
            this.editedItem = {
                id: item.id,
                title: item.title,
                cover: {
                    small: item.cover1,
                    large: item.cover2,
                    cover_jpg: item.cover_jpg,
                    cover_initial: item.cover_initial,
                },
                cover_signature: item.cover_signature,
                disposition_id: item.disposition.id,
                language_id: item.language_id,
                limit_id: item.limit.id,
                category_id: item.category.id,
                text: item.text,
                seen: item.seen,
                must_seen: item.must_seen,
                timestampSt: {
                    date: item.date_st,
                    time: item.date_st,
                },
                timestampEn: {
                    date: item.date_en,
                    time: item.date_en,
                },
                uploadedImages: [],
                cover_signature_required: item.cover_signature_required,
                author_id: item.author === null ? null : item.author.id,
                tags: item.tags.length>0?item.tags.split(","):[]
            };
            this.dialog = true;
        },
        setTimestamp(paramName, timestamp) {
            this.editedItem[paramName] = {
                date: timestamp.date,
                time: timestamp.time,
            };
        },
        coverUploadhandler(image) {
            //Если был нажат крестик в форме загрузки картинки
            if (image === undefined) {
                return;
            }

            if (this.editedItem.category_id === null) {
                this.showSnack("error", "Необходимо выбрать категорию!", 4000);
                document.getElementById("newsCover").value = null;
                this.$refs.newsCover.reset();
                return;
            }

            if (isFileSizeMoreThanLimit(image)) {
                let fileSize = getFileSizeInKilobyte(image);
                this.showSnack(
                    "error",
                    "Превышен лимит размера загружаемого файла, размер файла: " +
                    fileSize +
                    " КБ",
                    4000
                );
                //если ранее обложка была загружена
                //то оставляем её название в поле ввода
                //если ранее обложка не была загружена то очищаем поле ввода
                if (this.editedItem.cover === null) {
                    document.getElementById("newsCover").value = null;
                    this.$refs.newsCover.reset();
                } else {
                    let newsCoverFileInput = document.getElementById("newsCover")
                    newsCoverFileInput.value = null
                    this.newsCoverLabel = 'Заменить обложку'
                    this.$refs.newsCover.reset();
                }
                return;
            }

            this.overlay = true;

            let formData = new FormData();
            formData.append("file", image);
            formData.append("language_id", this.editedItem.language_id);
            formData.append("category_id", this.editedItem.category_id);

            axios
                .post("/api/v1/news/cover?_method=PUT", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then((response) => {
                    let allSizePath = response.data.allSizePath;
                    this.addToUploadedImages(allSizePath);
                    this.editedItem.cover = allSizePath;
                    //Ищем обложку в теле новости
                    var editor = document.querySelector("iframe").contentDocument.body;
                    let cover = editor.querySelector("#cover");
                    //Если обложка существует то заменяем её
                    if (cover !== null) {
                        this.updateCoverForEditor();
                    }
                    //Если не существует создаём новую
                    else {
                        this.setCoverForEditor();
                    }
                    this.overlay = false;
                    document.getElementById("newsCover").value = null;
                })
                .catch((error) => {
                    console.log(error);
                    this.showSnack(
                        "error",
                        'Ошибка при загружке картинки',
                        1500
                    );
                    this.overlay = false;
                    document.getElementById("newsCover").value = null;
                });
        },
        uploadSimpleImage(image) {
            //Если был нажат крестик в форме загрузки картинки
            if (image === undefined) {
                return;
            }

            if (isFileSizeMoreThanLimit(image)) {
                let fileSize = getFileSizeInKilobyte(image);
                this.showSnack(
                    "error",
                    "Превышен лимит размера загружаемого файла, размер файла: " +
                    fileSize +
                    " КБ",
                    4000
                );
                document.getElementById("simpleImage").value = null;
                this.$refs.simpleImage.reset();
                return;
            }

            this.overlay = true;
            let formData = new FormData();
            formData.append("file", image);

            axios
                .post("/api/v1/news/simple-image?_method=PUT", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then((response) => {
                    let path = response.data.path;
                    this.addToUploadedImages(path);

                    this.editor.execCommand(
                        "mceInsertContent",
                        false,
                        `<img
                                src="` +
                        path +
                        `"
                                data-mce-src="` +
                        path +
                        `"
                        </img>`
                    );

                    this.editedItem.text = this.editor.getContent();
                    this.overlay = false;
                    document.getElementById("simpleImage").value = null;
                    this.$refs.simpleImage.reset();
                })
                .catch(function (error) {
                    document.getElementById("simpleImage").value = null;
                    this.$refs.simpleImage.reset();
                });
        },
        addToUploadedImages(allSizePath) {
            if (allSizePath instanceof Object) {
                for (let i in allSizePath) {
                    let path = allSizePath[i];
                    this.editedItem.uploadedImages.push({path: path});
                }
            } else {
                this.editedItem.uploadedImages.push({path: allSizePath});
            }
        },
        setTinymceCustomButtons() {
            this.tinymceInit.setup = (editor) => {
                editor.ui.registry.addButton("simpleImageButton", {
                    text: "Загрузить картинку",
                    onAction: () => {
                        this.$refs.simpleImage.$refs.input.click();
                    },
                });

                editor.ui.registry.addButton("previewButton", {
                    text: "Предпросмотр",
                    onAction: () => {
                        axios
                            .post("/preview/store", {
                                id: this.previewId,
                                text: this.editedItem.text,
                                title: this.editedItem.title,
                                cover: this.editedItem.cover.cover_initial,
                                timestampSt: this.editedItem.timestampSt,
                            })
                            .then((response) => {
                                this.previewId = response.data.id;
                                window.open("/preview/" + this.previewId);
                            })
                            .catch(function (error) {
                            });
                    },
                });

                editor.on('ExecCommand', function (e) {
                    if (e.command === 'mceMedia') {
                        let mediaInputs = document.getElementsByClassName('tox-form__controls-h-stack')[1]
                        let widthInput = mediaInputs.getElementsByTagName('input')[0]
                        let heightInput = mediaInputs.getElementsByTagName('input')[1]
                        widthInput.value = 800
                        heightInput.value = 449
                    }
                });

                editor.on('paste', function (e) {
                    setTimeout(function () {
                        editor.dom.setAttrib(editor.dom.select('a'), 'target', '_blank');
                    }, 500)
                });

            };
        },
        closeDialog() {
            if (this.editedItem.uploadedImages.length !== 0) {
                this.deleteUploadedImagesOfNotCreatedNews();
            }
            this.dialog = false;
        },
        deleteUploadedImagesOfNotCreatedNews() {
            axios
                .post("/api/v1/news/image?_method=DELETE", {
                    uploadedImages: this.editedItem.uploadedImages,
                })
                .then((response) => {
                    let path = response.data.path;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        setCoverForEditor() {
            let newCoverPath = this.editedItem.cover.large;
            this.editor.execCommand(
                "mceInsertContent",
                false,
                `</br>` +
                `<img
                                src="` +
                newCoverPath +
                `"
                                data-mce-src="` +
                newCoverPath +
                `"
                                id="cover"
                        </img>`
            );
            this.editedItem.text = this.editor.getContent();
        },
        updateCoverForEditor() {
            let updatedCoverPath = this.editedItem.cover.large;
            this.editor.dom.setAttrib(this.editor.dom.select("#cover"), {
                src: updatedCoverPath,
            });
            this.editor.dom.setAttrib(this.editor.dom.select("#cover"), {
                "data-mce-src": updatedCoverPath,
            });
            this.editedItem.text = this.editor.getContent();
        },
        activateEditor() {
            this.editorActivated = true;
        },
    },
};
</script>

<style>
[data-alloy-vertical-dir="toptobottom"] {
    position: relative !important;
    left: 0px !important;
    top: 0px !important;
    width: 100% !important;
}

.tox-editor-container {
    padding-top: 0px !important;
}

.tox .tox-dialog--width-lg {
    height: 100% !important;
    max-width: 100% !important;
}
</style>
