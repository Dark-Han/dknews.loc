<template>
    <div>
        <v-row>
            <v-col>
                <v-menu
                        v-model="dateMenu"
                        :close-on-content-click="false"
                        :nudge-right="40"
                        transition="scale-transition"
                        offset-y
                        min-width="290px"
                >
                    <template v-slot:activator="{ on, attrs }">
                        <v-text-field
                                v-model="formattedDate"
                                label="Дата"
                                prepend-icon="mdi-calendar"
                                readonly
                                v-bind="attrs"
                                v-on="on"
                        ></v-text-field>
                    </template>
                    <v-date-picker
                            v-model="timestamp.date"
                            locale="ru"
                            @input="dateMenu = false"
                    ></v-date-picker>
                </v-menu>
            </v-col>
            <v-col>
                <v-menu
                        ref="timeMenu"
                        v-model="timeMenu"
                        :close-on-content-click="false"
                        :nudge-right="40"
                        transition="scale-transition"
                        offset-y
                        max-width="290px"
                        min-width="290px"
                >
                    <template v-slot:activator="{ on, attrs }">
                        <v-text-field
                                v-model="timestamp.time"
                                label="Время"
                                prepend-icon="mdi-clock-time-four-outline"
                                readonly
                                v-bind="attrs"
                                v-on="on"
                        ></v-text-field>
                    </template>
                    <v-time-picker
                            v-if="timeMenu"
                            format="24hr"
                            v-model="timestamp.time"
                            full-width
                            @click:minute="$refs.timeMenu.save(timestamp.time)"
                    ></v-time-picker>
                </v-menu>
            </v-col>
        </v-row>
    </div>
</template>

<script>
    export default {
        props:['currentDate','editedIndex','type'],
        data:()=>({
            timeMenu:false,
            dateMenu:false,
            formattedDate:null,
            timestamp:{
                date:null,
                time:null
            }
        }),
        created(){
            this.setTimestampWhenComponentCreatedByEditedIndexValue();
        },
        watch:{
            'timestamp.date':function (val) {
                this.formattedDate=this.getDateStrToCalendarViewFromStrDevidedByDash(val);
                this.emitThatTimestampHasBeenSet();
            },
            'timestamp.time':function (val) {
                this.emitThatTimestampHasBeenSet();
            }
        },
        methods:{
            emitThatTimestampHasBeenSet(){
                this.$emit('onSetTimestamp',this.timestamp);
            },
            setTimestampWhenComponentCreatedByEditedIndexValue(){
                if(this.editedIndex>-1){
                    this.setEditedItemDate();
                    this.setEditedItemTime();
                    this.emitThatTimestampHasBeenSet();
                }else{
                    this.setTimestampToNow();
                    this.emitThatTimestampHasBeenSet();
                }
            },
            getDateStrToCalendarViewFromDateType(date){
                if (!date) return null
                let day = date.getDate()<10?'0'+date.getDate():date.getDate();

                let month=date.getMonth()+1;
                month = month<10?'0'+month:month;

                let year = date.getFullYear();

                return `${day}.${month}.${year}`;
            },
            getDateStrToCalendarValueFromDateType(date){
                if (!date) return null
                let day = date.getDate()<10?'0'+date.getDate():date.getDate();

                let month=date.getMonth()+1;
                month = month<10?'0'+month:month;

                let year = date.getFullYear();

                return `${year}-${month}-${day}`;
            },
            getDateStrToCalendarViewFromStrDevidedByDash(dateStr){
                let date=dateStr.split('-');
                return `${date[2]}.${date[1]}.${date[0]}`;
            },
            setTimestampToNow(){
                let aktobeDateTime=new Date().toLocaleString('en', {timeZone: 'Asia/Aqtobe'});
                let date = new Date(aktobeDateTime)
                this.setDate(date)
                this.setTime(date)
            },
            setDate(date){
                if(this.type==='date_en'){
                    date.setMonth(date.getMonth() + 2);
                    this.formattedDate=this.getDateStrToCalendarViewFromDateType(date);
                }else{
                    this.formattedDate=this.getDateStrToCalendarViewFromDateType(date);
                }

                this.timestamp.date=this.getDateStrToCalendarValueFromDateType(date);
            },
            setTime(date){
                this.timestamp.time=(date.getHours()<10?'0'+date.getHours():date.getHours())
                        + ':'
                        + (date.getMinutes() < 10 ? '0' : '')
                        + date.getMinutes();
            },
            setEditedItemDate(){
                let date=new Date(this.currentDate.date);
                this.formattedDate=this.getDateStrToCalendarViewFromDateType(date);
                this.timestamp.date=this.getDateStrToCalendarValueFromDateType(date);
            },
            setEditedItemTime(){
                let date=new Date(this.currentDate.date);

                this.timestamp.time=(date.getHours()<10?'0'+date.getHours():date.getHours())
                        + ':'
                        + (date.getMinutes() < 10 ? '0' : '')
                        + date.getMinutes();
            }
        }
    }
</script>
