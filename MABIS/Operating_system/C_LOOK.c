#include<stdio.h>

#include<math.h>

int main(){
    int headposition, n, i, j, seek = 0, maxrange = 199, difference, temp, temp1 = 0, temp2 = 0;
    float averageSeekTime;

    printf("Enter the number of queue requests: ");
    scanf("%d", &n);

    int queue[n + 1], queue1[n], queue2[n];

    printf("Enter the head position: ");
    scanf("%d", &headposition);

    printf("Enter the disk positions to be read (queue): ");
    for(i = 0; i < n; i++){
        scanf("%d", &temp);
        if(temp > headposition){
            queue1[temp1] = temp;
            temp1++;
        } else {
            queue2[temp2] = temp;
            temp2++;
        }
    }

    /* Sort queue1 ascending (requests greater than head position) */
    for(i = 0; i < temp1 - 1; i++){
        for(j = i + 1; j < temp1; j++){
            if(queue1[i] > queue1[j]){
                temp = queue1[i];
                queue1[i] = queue1[j];
                queue1[j] = temp;
            }
        }
    }

    /* Sort queue2 ascending (requests less than or equal to head position) */
    for(i = 0; i < temp2 - 1; i++){
        for(j = i + 1; j < temp2; j++){
            if(queue2[i] > queue2[j]){
                temp = queue2[i];
                queue2[i] = queue2[j];
                queue2[j] = temp;
            }
        }
    }

    /* Merge: head, then queue1 ascending, then queue2 ascending (C-LOOK order) */
    queue[0] = headposition;

    for(i = 1, j = 0; j < temp1; i++, j++)
        queue[i] = queue1[j];

    for(i = temp1 + 1, j = 0; j < temp2; i++, j++)
        queue[i] = queue2[j];

    printf("\nSeek Sequence:\n%d", queue[0]);

    for(j = 0; j < n; j++){
        difference = abs(queue[j + 1] - queue[j]);
        seek = seek + difference;
        printf(" -> %d", queue[j + 1]);
    }

    averageSeekTime = seek / (float)n;

    printf("\n\nTotal Seek Time = %d", seek);
    printf("\nAverage Seek Time = %.2f", averageSeekTime);

    return 0;
}

