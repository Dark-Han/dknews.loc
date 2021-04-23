<template>
	<div class="flexCenter">
		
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
		
		<v-form color="white" class='loginForm'>
			<v-form v-model="valid" ref="form">
				<v-container>
					<v-row>
						<v-col cols="12">
							<v-text-field
									label="Имя"
									v-model="form.name"
									:rules="[v => !!v || 'Введите имя!']"
									required
									outlined
									dense
									@keyup.enter="login"
							></v-text-field>
						</v-col>
						<v-col cols="12">
							<v-text-field
									label="Email"
									v-model="form.email"
									:rules="[v => !!v || 'Введите email!']"
									required
									outlined
									dense
									@keyup.enter="login"
							></v-text-field>
						</v-col>
						<v-col cols="12">
						<v-text-field
								label="Пароль"
								v-model="form.password"
								:append-icon="show ? 'mdi-eye' : 'mdi-eye-off'"
								:rules="[v => !!v || 'Введите пароль!']"
								required
								:type="show ? 'text' : 'password'"
								@click:append="show = !show"
								outlined
								dense
						></v-text-field>
					</v-col>
						<v-col cols="12">
							<v-text-field
									label="Повторите пароль"
									v-model="form.password_confirmation"
									:append-icon="show ? 'mdi-eye' : 'mdi-eye-off'"
									:rules="[v => !!v || 'Введите пароль!']"
									required
									:type="show ? 'text' : 'password'"
									@click:append="show = !show"
									outlined
									dense
							></v-text-field>
						</v-col>
					</v-row>
					<v-row>
						<v-col cols="12" style="padding-top:0px !important">
							<v-btn color="success" @click="login">Войти</v-btn>
						</v-col>
					</v-row>
				</v-container>
			</v-form>
		</v-form>
		<v-snackbar v-model="snackbar.show" right top :color="snackbar.color" :timeout="snackbar.time">
			{{ snackbar.text }}
			<v-icon @click="snackbar.show = false" color="white">mdi-close-circle-outline</v-icon>
		</v-snackbar>
	</div>
</template>

<script>
    import mainFunctional from "../../mixins/main.js";
    export default {
        mixins:[mainFunctional],
        data() {
            return {
                show: false,
                valid:true,
                overlay:false,
                form:{
                    name:'',
                    email:'',
                    password:'',
                    password_confirmation:''
                }
            };
        },
        methods:{
            login(){
                this.$refs.form.validate();
                if (this.valid) {
                    this.overlay=true;
                    axios.post("/api/v1/register",this.form).then(res => {
                        let token=res.data.token;
                        axios.defaults.headers.common['Authorization'] = token;
                        localStorage.setItem('authToken',token);
                        this.overlay=false;
                        this.$router.push('/admin');
                    }).catch(error =>{
                        this.overlay=false;
                        
                        let errResponse=error.response.data;
                        if('errors' in errResponse){
                            let errors=error.response.data.errors;
                            let firstError;
                            for (let i in errors){
                                firstError=errors[i][0];
                                break;
                            }
                            this.showSnack("error", firstError);
                        }else{
                            this.showSnack("error", errResponse.msg);
                        }
                    });
                }
            }
        }
    };
</script>
<style>
	.flexCenter {
		width: 100%;
		height: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.loginForm {
		border: 1px solid #5f5f5f;
		padding-left: 20px;
		padding-right: 20px;
		border-radius: 10px;
		width: 30%;
	}
</style>