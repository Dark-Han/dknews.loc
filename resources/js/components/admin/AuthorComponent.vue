<template>
    <div>
        <v-skeleton-loader
            class="mx-auto"
            type="table-heading,table-thead,table-tbody"
            v-show="skeleton"
        ></v-skeleton-loader>
        <v-data-table
            :headers="headers"
            :items="data"
            :items-per-page="data.length"
            class="elevation-1"
            :search="search"
            hide-default-footer
            v-show="!skeleton"
        >
            <template v-slot:top>
                <v-toolbar flat color="white">
                    <v-toolbar-title>Авторы</v-toolbar-title>
                    <v-divider class="mx-4" inset vertical></v-divider>
                    <v-dialog v-model="dialog" max-width="650px">
                        <template v-slot:activator="{ on }">
                            <v-row>
                                <v-col cols="8">
                                    <v-btn color="success" dark class="mb-2" v-on="on"
                                    >Добавить
                                    </v-btn
                                    >
                                </v-col>
                                <v-col cols="4">
                                    <v-text-field
                                        v-model="search"
                                        append-icon="mdi-magnify"
                                        label="Поиск"
                                        single-line
                                        hide-details
                                        class="searchInput"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </template>
                        <v-card>
                            <v-card-title class="headline" :class="[isSuccess ? 'success' : 'warning']">
                                <span style="color:white">{{ formTitle }}</span>
                            </v-card-title>

                            <v-card-text>
                                <v-container>
                                    <v-form ref="form"
                                            v-model="valid"
                                            lazy-validation
                                            :class="[isSuccess ? 'addForm' : 'editForm']">
                                        <v-row>
                                            <v-col cols="12">
                                                <v-text-field
                                                    v-model="editedItem.full_name"
                                                    label="Ф.И.О"
                                                    :rules="requiredText('Ф.И.О')"
                                                ></v-text-field>

                                                <v-file-input
                                                    accept="image/png, image/jpeg, image/bmp"
                                                    prepend-icon="mdi-camera"
                                                    label="Аватар"
                                                    :placeholder="coverPlaceHolder"
                                                    v-model="editedItem.avatar"
                                                ></v-file-input>

                                                <v-autocomplete
                                                    v-model="editedItem.position_id"
                                                    item-value="id"
                                                    item-text="name"
                                                    :items="positions"
                                                    label="Должность"
                                                ></v-autocomplete>

                                                <v-textarea
                                                    name="input-7-1"
                                                    label="Биография"
                                                    v-model="editedItem.biography"
                                                    rows="3"
                                                    counter="500"
                                                    :rules="maxLength(500)"
                                                ></v-textarea>

                                                <v-textarea
                                                    name="input-7-1"
                                                    label="Образование"
                                                    v-model="editedItem.education"
                                                    rows="3"
                                                    counter="500"
                                                    :rules="maxLength(500)"
                                                ></v-textarea>

                                                <v-textarea
                                                    name="input-7-1"
                                                    label="Сертификаты и награды"
                                                    v-model="editedItem.certificates_and_awards"
                                                    rows="3"
                                                    counter="500"
                                                    :rules="maxLength(500)"
                                                ></v-textarea>
                                            </v-col>
                                        </v-row>
                                    </v-form>
                                </v-container>
                            </v-card-text>

                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="error darken-1" text @click="close">Отмена</v-btn>
                                <v-btn color="success darken-1" text @click="save"
                                >Сохранить
                                </v-btn
                                >
                            </v-card-actions>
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
                >mdi-close-circle-outline
                </v-icon
                >
            </template>
        </v-snackbar>
    </div>
</template>

<script>
import main from "../../mixins/main.js";

export default {
    mixins: [main],
    data: () => ({
        data: [],
        positions: [],
        headers: [
            {text: "Действия", value: "actions", sortable: false, width: 20},
            {text: "Ф.И.О", value: "full_name", sortable: false},
            {text: "Должность", value: "position.name", sortable: false},
            {text: "Биография", value: "biography", sortable: false},
            {text: "Образование", value: "education", sortable: false},
            {text: "Сертификаты и награды", value: "certificates_and_awards", sortable: false},
        ],
        avatarUrl: '',
        coverPlaceHolder: '',
        editedItem: {
            full_name: "",
            biography: "",
            education: "",
            certificates_and_awards: "",
            avatar: null,
            position_id: null,
        },
        defaultItem: {
            full_name: "",
            biography: "",
            education: "",
            certificates_and_awards: "",
            avatar: null,
            position_id: null,
        },
    }),
    created() {
        this.index();
    },
    watch: {
        editedIndex(newValue) {
            if (newValue > -1) {
                this.editedItem.avatar = null
                this.coverPlaceHolder = 'Заменить аватар'
                return
            }
            this.coverPlaceHolder = ''
        },
    },
    methods: {
        index() {
            axios
                .get("/api/v1/authors")
                .then((response) => {
                    var res = response.data;
                    this.data = res.authors;
                    this.positions = res.positions;
                    this.skeleton = false;
                })
                .catch(function (error) {
                });
        },
        store() {
            var validate = this.$refs.form.validate();
            let formData = this.makeFormDataFrom(this.editedItem)
            if (validate) {
                axios.post('/api/v1/authors', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then((res) => {
                    this.showSnack("success", "Данные успешно добавлены!");
                    this.data.unshift(res.data.author);
                    this.close();
                })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        },
        update() {
            var validate = this.$refs.form.validate();
            if (validate) {
                axios.post("/api/v1/authors/" + this.editedItem.id + "?_method=PUT", this.makeFormDataFrom(this.editedItem), {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                })
                    .then((res) => {
                        this.showSnack("success", "Данные успешно изменены!");
                        Object.assign(this.data[this.editedIndex], res.data.author);
                        this.close();
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        },
        deleteItem() {
            axios.post("/api/v1/authors/" + this.editedItem.id + "?_method=DELETE", {
                avatar: this.editedItem.avatar
            })
                .then((res) => {
                    this.data.splice(this.editedIndex, 1);
                    this.showSnack("success", "Данные успешно удалены!");
                    this.close();
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
    },
};
</script>
